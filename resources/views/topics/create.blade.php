@extends('layouts.app')

@section('content')
    <div class="bg-white border rounded p-4">
        <h1 class="text-xl font-semibold">Create Topic</h1>

        <form method="POST" action="{{ route('topics.store') }}" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium">Title</label>
                <input name="title" required class="mt-1 w-full border rounded px-2 py-1" />
            </div>
            <div>
                <label class="block text-sm font-medium">Content (first post)</label>
                <textarea name="content" rows="6" required class="mt-1 w-full border rounded px-2 py-1"></textarea>
            </div>
            <div>
                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">Create</button>
            </div>
        </form>
    </div>
@endsection
