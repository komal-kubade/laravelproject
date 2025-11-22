@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto mt-12">
        <div class="card">
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">🔑 Welcome Back</h1>
                <p class="text-gray-600 mt-2">Login to continue your discussion</p>
            </div>

            @if($errors->any())
                <div class="alert-error mb-4">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📧 Email</label>
                    <input name="email" type="email" required class="w-full" placeholder="your@email.com" />
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">🔒 Password</label>
                    <input name="password" type="password" required class="w-full" placeholder="••••••••" />
                </div>
                <div class="flex items-center justify-between mb-6">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>
                <button type="submit" class="btn-primary w-full">🚀 Login</button>
            </form>
            
            <div class="mt-6 text-center text-sm text-gray-600">
                Don't have an account? <a href="/register" class="text-purple-600 font-semibold hover:underline">Register here</a>
            </div>
        </div>
    </div>
@endsection
