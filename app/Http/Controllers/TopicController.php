<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    public function index()
    {
        $topics = Topic::withCount('posts')->orderBy('updated_at', 'desc')->paginate(10);
        return view('topics.index', compact('topics'));
    }

    public function create()
    {
        return view('topics.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255', 'content' => 'required|string']);

        $title = $request->input('title');
        $topic = Topic::create([
            'title' => $title,
            'slug' => Str::slug($title) . '-' . time(),
            'user_id' => Auth::id(),
        ]);

        // create first post in the topic
        Post::create([
            'topic_id' => $topic->id,
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
        ]);

        if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'id' => $topic->id,
                'url' => route('topics.show', $topic->id),
            ]);
        }

        return redirect()->route('topics.show', $topic->id)->with('success', 'Topic created.');
    }

    public function show(Topic $topic, Request $request)
    {
        // paginate top-level posts
        $posts = Post::where('topic_id', $topic->id)->whereNull('parent_id')
            ->with('user')
            ->orderBy('created_at')
            ->paginate(10);

        // For each top-level post, paginate its immediate children separately using a per-post page param
        foreach ($posts as $post) {
            $pageParam = 'replies_page_' . $post->id;
            $page = (int) $request->query($pageParam, 1);
            $children = Post::where('parent_id', $post->id)->with('user')->orderBy('created_at')
                ->paginate(3, ['*'], $pageParam, $page);
            $post->setRelation('children', $children);
        }

        return view('topics.show', compact('topic', 'posts'));
    }
}
