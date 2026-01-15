@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Welcome Back!</h1>
            <p class="text-slate-500 text-sm mt-2">Log in to manage your tasks effectively</p>
        </div>

        <div class="flex p-1 bg-slate-100 rounded-xl mb-8">
            <button class="flex-1 py-2 text-sm font-bold bg-white rounded-lg shadow-sm text-blue-600">Login</button>
            <a href="{{ route('register') }}" class="flex-1 py-2 text-sm font-medium text-slate-500 text-center hover:text-slate-700">Register</a>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">Success</h3>
                        <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Login Failed</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc space-y-1 ml-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1 ml-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition @error('email') border-red-500 @enderror" placeholder="name@company.com" required>
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <div class="flex justify-between mb-1 ml-1">
                    <label class="text-xs font-bold uppercase text-slate-500">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-600 hover:underline">Forgot?</a>
                </div>
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition @error('password') border-red-500 @enderror" placeholder="••••••••" required>
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-[0.98]">
                Sign In
            </button>
        </form>

        <div class="mt-8 relative">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
            <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-slate-400 font-semibold">Or continue with</span></div>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4">
            <a href="{{ route('oauth.google.redirect') }}" class="flex items-center justify-center py-3 border border-slate-200 rounded-2xl hover:bg-slate-50 transition-all duration-200 shadow-sm hover:shadow-md">
                <i class="fab fa-google mr-2 text-red-500 text-lg"></i>
                <span class="text-sm font-bold text-slate-700">Google</span>
            </a>
            <a href="{{ route('oauth.github.redirect') }}" class="flex items-center justify-center py-3 border border-slate-200 rounded-2xl hover:bg-slate-50 transition-all duration-200 shadow-sm hover:shadow-md">
                <i class="fab fa-github mr-2 text-slate-800 text-lg"></i>
                <span class="text-sm font-bold text-slate-700">GitHub</span>
            </a>
        </div>
    </div>
</div>
@endsection
