@extends('layouts.app')

@section('content')
    <div class="bg-white border rounded p-4">
        <div class="text-sm text-gray-500">Thread view</div>
        <h2 class="text-xl font-semibold mt-2">Viewing full thread for post #{{ $post->id }}</h2>
        <div class="mt-4">
            @include('topics._post', ['post' => $post, 'depth' => 0])
        </div>
        <div class="mt-6">
            <a href="{{ route('topics.show', $post->topic_id) }}" class="text-sm text-blue-600">Back to topic</a>
        </div>
    </div>
@endsection
