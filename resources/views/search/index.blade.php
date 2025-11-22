@extends('layouts.app')

@section('content')
    <div class="bg-white border rounded p-4">
        <h1 class="text-xl font-semibold">Search results</h1>

        <form action="{{ route('search') }}" method="GET" class="mt-3">
            <input id="search-input" name="q" value="{{ $q }}" placeholder="Search topics and posts..." class="w-full border rounded px-2 py-1" />
        </form>

        @if($q === '')
            <p class="mt-4 text-gray-500">Enter a search term to find topics and posts.</p>
        @else
            <div class="mt-4">
                <h2 class="font-semibold">Topics matching "{{ $q }}"</h2>
                @if(isset($topics) && $topics->count())
                    <div class="mt-2 space-y-2">
                        @foreach($topics as $topic)
                            <div class="p-3 border rounded bg-gray-50">
                                <a href="{{ route('topics.show', $topic->id) }}" class="font-medium text-gray-800">{{ $topic->title }}</a>
                                <div class="text-sm text-gray-500">Updated {{ $topic->updated_at->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $topics->links() }}</div>
                @else
                    <p class="mt-2 text-gray-500">No topics found.</p>
                @endif
            </div>

            <div class="mt-6">
                <h2 class="font-semibold">Posts matching "{{ $q }}"</h2>
                @if(isset($posts) && $posts->count())
                    <div class="mt-2 space-y-2">
                        @foreach($posts as $post)
                            <div class="p-3 border rounded bg-gray-50">
                                <div class="text-sm text-gray-500">In topic: <a href="{{ route('topics.show', $post->topic->id) }}" class="text-blue-600">{{ $post->topic->title }}</a></div>
                                <div class="mt-1 text-gray-800">{!! nl2br(e(\Illuminate\Support\Str::limit($post->content, 300))) !!}</div>
                                <div class="text-sm text-gray-500">By: {{ $post->user ? $post->user->name : 'Guest' }} • {{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $posts->links() }}</div>
                @else
                    <p class="mt-2 text-gray-500">No posts found.</p>
                @endif
            </div>
        @endif
    </div>
@endsection
