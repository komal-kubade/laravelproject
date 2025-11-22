<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Forum') }}</title>
    @php $manifestPath = public_path('build/manifest.json'); @endphp

    @if (file_exists($manifestPath))
        @php $manifest = json_decode(file_get_contents($manifestPath), true); @endphp
        @if(!empty($manifest['resources/css/app.css']['file']))
            <link rel="stylesheet" href="{{ asset('build/'.$manifest['resources/css/app.css']['file']) }}">
        @endif
    @else
        @vite(['resources/css/app.css'])
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <nav class="sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <a href="/" class="logo text-2xl">{{ config('app.name', 'LaravelForum') }}</a>
                <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                    <input id="search-input" name="q" value="{{ request('q') }}" placeholder="🔍 Search topics and posts..." class="rounded-lg px-4 py-2 w-80" />
                </form>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    <button id="create-topic-btn" class="btn-primary">✨ Create Topic</button>
                    <div class="flex items-center space-x-2">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <span class="hidden sm:inline font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                    </div>
                @else
                    <a href="/login" class="btn-secondary">Login</a>
                    <a href="/register" class="btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Create Topic Modal -->
    <div id="create-topic-modal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden backdrop-blur-sm z-50">
        <div class="modal-content w-full max-w-2xl p-8 mx-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">✨ Create New Topic</h2>
                <button id="create-topic-close" class="text-gray-400 hover:text-gray-600 text-2xl transition-colors">✕</button>
            </div>
            <div class="mt-4">
                @auth
                    <form id="create-topic-form" method="POST" action="{{ route('topics.store') }}">
                        @csrf
                        <div>
                            <label class="block text-sm text-gray-700">Title</label>
                            <input name="title" required class="w-full border rounded p-2 mt-1" />
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm text-gray-700">Content</label>
                            <textarea name="content" rows="5" required class="w-full border rounded p-2 mt-1"></textarea>
                        </div>
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" id="create-topic-cancel" class="btn-secondary">Cancel</button>
                            <button type="submit" class="btn-primary">🚀 Create Topic</button>
                        </div>
                    </form>
                @else
                    <p>Please <a href="/login" class="text-blue-600">login</a> to create a topic.</p>
                @endauth
            </div>
        </div>
    </div>

    <main class="container py-8">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">⚠️ {{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>

        @php $manifestPath = public_path('build/manifest.json'); @endphp
        @if (file_exists($manifestPath))
            @if(!empty($manifest['resources/js/app.js']['file']))
                <script type="module" src="{{ asset('build/'.$manifest['resources/js/app.js']['file']) }}"></script>
            @endif
        @else
            @vite(['resources/js/app.js'])
        @endif

    </body>
    </html>
