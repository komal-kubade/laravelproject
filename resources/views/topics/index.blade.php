@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">💬 Discussion Topics</h1>
        <div>
            @auth
                {{-- Use the Create Topic button in the navbar (avoid duplicate buttons) --}}
            @else
                <a href="/login" class="btn-primary">🔑 Login to create</a>
            @endauth
        </div>
    </div>

    <div class="space-y-4">
        @foreach($topics as $topic)
            <div class="card topic-card">
                <a href="{{ route('topics.show', $topic->id) }}" class="block">
                    <h2 class="text-xl font-bold text-gray-800 hover:text-purple-600 transition-colors">📝 {{ $topic->title }}</h2>
                    <div class="flex items-center mt-3 text-sm text-gray-500 space-x-4">
                        <span class="badge">💬 {{ $topic->posts_count }} posts</span>
                        <span>🕒 {{ $topic->updated_at->diffForHumans() }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $topics->links() }}
    </div>
@endsection
