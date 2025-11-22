<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:posts,id',
        ]);

        if (Auth::check() && Auth::user()->is_blocked) {
            return back()->withErrors('Your account is blocked');
        }

        $post = Post::create([
            'topic_id' => $request->input('topic_id'),
            'user_id' => Auth::id(),
            'parent_id' => $request->input('parent_id'),
            'content' => $request->input('content'),
        ]);

        // eager load relations for rendering
        $post->load('user', 'children');

        if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('topics._post', ['post' => $post, 'depth' => 0])->render();
            return response()->json(['success' => true, 'html' => $html, 'post_id' => $post->id]);
        }

        return back()->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        if (Auth::id() !== $post->user_id && !(Auth::user() && Auth::user()->is_admin)) {
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id && !(Auth::user() && Auth::user()->is_admin)) {
            abort(403);
        }
        $request->validate(['content' => 'required|string']);
        $post->content = $request->input('content');
        $post->save();
        return redirect()->route('topics.show', $post->topic_id)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        // allow owner or admin
        if (Auth::id() !== $post->user_id && !(Auth::user() && Auth::user()->is_admin)) {
            abort(403);
        }
        $post->delete();
        return back()->with('success', 'Post deleted.');
    }

    public function report(Post $post)
    {
        $post->is_reported = true;
        $post->save();
        return back()->with('success', 'Post reported.');
    }

    public function like(Post $post)
    {
        if (!Auth::check()) abort(403);
        $user = Auth::user();
        // create like if not exists
        \App\Models\Like::firstOrCreate([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
        return back();
    }

    public function unlike(Post $post)
    {
        if (!Auth::check()) abort(403);
        $user = Auth::user();
        \App\Models\Like::where('user_id', $user->id)->where('post_id', $post->id)->delete();
        return back();
    }

    public function blockUser(Request $request, User $user)
    {
        // only admin
        if (!(Auth::user() && Auth::user()->is_admin)) abort(403);
        $user->is_blocked = true;
        $user->save();
        return back()->with('success', 'User blocked.');
    }

    public function unblockUser(Request $request, User $user)
    {
        // only admin
        if (!(Auth::user() && Auth::user()->is_admin)) abort(403);
        $user->is_blocked = false;
        $user->save();
        return back()->with('success', 'User unblocked.');
    }

    public function thread(Post $post)
    {
        // Load all posts in the topic and build a nested tree, then find subtree for $post
        $all = Post::where('topic_id', $post->topic_id)->with('user')->orderBy('created_at')->get();

        $map = [];
        foreach ($all as $p) {
            $map[$p->id] = $p;
            // ensure a container for children
            $map[$p->id]->childrenCollection = [];
        }

        foreach ($map as $p) {
            if ($p->parent_id && isset($map[$p->parent_id])) {
                $map[$p->parent_id]->childrenCollection[] = $p;
            }
        }

        if (!isset($map[$post->id])) {
            abort(404);
        }

        $root = $map[$post->id];
        // Set 'children' relation for compatibility with the _post partial
        $root->setRelation('children', collect($root->childrenCollection));

        // For all descendants, also set their children relations (so recursion works)
        $nodeQueue = [$root];
        while ($node = array_shift($nodeQueue)) {
            $children = $node->childrenCollection ?? [];
            foreach ($children as $child) {
                $child->setRelation('children', collect($child->childrenCollection ?? []));
                $nodeQueue[] = $child;
            }
        }

        return view('posts.thread', ['post' => $root]);
    }
}
