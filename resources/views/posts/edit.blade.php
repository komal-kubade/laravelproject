@extends('layouts.app')

@section('content')
    <div class="bg-white border rounded p-4">
        <h1 class="text-xl font-semibold">Edit Post</h1>
        <form method="POST" action="{{ route('posts.update', $post->id) }}" class="mt-4">
            @csrf
            @method('PUT')
            <textarea name="content" rows="6" class="w-full border rounded px-2 py-1">{{ $post->content }}</textarea>
            <div class="mt-3">
                <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded">Save</button>
            </div>
        </form>
    </div>
@endsection
