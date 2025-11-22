<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));

        $topics = collect();
        $posts = collect();

        if ($q !== '') {
            $like = '%' . $q . '%';
            $topics = Topic::where('title', 'like', $like)
                ->orderBy('updated_at', 'desc')
                ->paginate(10);
            $topics->appends(request()->query());

            $posts = Post::where('content', 'like', $like)
                ->with('user', 'topic')
                ->orderBy('created_at', 'desc')
                ->paginate(10, ['*'], 'posts_page');
            $posts->appends(request()->query());
        }

        return view('search.index', compact('q', 'topics', 'posts'));
    }
}
