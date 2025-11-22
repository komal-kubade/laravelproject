@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto mt-12">
        <div class="card">
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">✨ Join Us</h1>
                <p class="text-gray-600 mt-2">Create your account to get started</p>
            </div>

            @if($errors->any())
                <div class="alert-error mb-4">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">👤 Name</label>
                    <input name="name" type="text" required class="w-full" placeholder="Your full name" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📧 Email</label>
                    <input name="email" type="email" required class="w-full" placeholder="your@email.com" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">🔒 Password</label>
                    <input name="password" type="password" required class="w-full" placeholder="••••••••" />
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">✔️ Confirm Password</label>
                    <input name="password_confirmation" type="password" required class="w-full" placeholder="••••••••" />
                </div>
                <button type="submit" class="btn-primary w-full">🚀 Create Account</button>
            </form>
            
            <div class="mt-6 text-center text-sm text-gray-600">
                Already have an account? <a href="/login" class="text-purple-600 font-semibold hover:underline">Login here</a>
            </div>
        </div>
    </div>
@endsection
