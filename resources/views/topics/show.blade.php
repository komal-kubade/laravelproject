@extends('layouts.app')

@section('content')
    <div class="card mb-6">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-gray-900">{{ $topic->title }}</h1>
                <div class="flex items-center mt-3 space-x-2">
                    <div class="user-avatar text-sm">{{ strtoupper(substr($topic->user ? $topic->user->name : 'G', 0, 1)) }}</div>
                    <span class="text-gray-600 font-medium">{{ $topic->user ? $topic->user->name : 'Guest' }}</span>
                    <span class="text-gray-400">•</span>
                    <span class="text-gray-500 text-sm">{{ $topic->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        @foreach($posts as $post)
            @include('topics._post', ['post' => $post, 'depth' => 0])
        @endforeach
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>

    @auth
        <div class="card">
            <h2 class="text-xl font-bold text-gray-800 mb-4">✍️ Add your reply</h2>
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf
                <input type="hidden" name="topic_id" value="{{ $topic->id }}">
                <textarea name="content" rows="4" placeholder="Share your thoughts..." class="w-full" required></textarea>
                <div class="mt-4 flex justify-end">
                    <button class="btn-primary">🚀 Post Reply</button>
                </div>
            </form>
        </div>
    @else
        <div class="card text-center">
            <p class="text-gray-600">Please <a href="/login" class="text-purple-600 font-semibold hover:underline">login</a> to reply to this topic.</p>
        </div>
    @endauth

@endsection
