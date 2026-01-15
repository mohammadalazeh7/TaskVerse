@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-sm border border-gray-100 text-center">
        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl">
            <i class="fas fa-key"></i>
        </div>
        <h2 class="text-xl font-bold text-slate-800">Forgot Password?</h2>
        <p class="text-slate-500 text-sm mt-2 mb-8">No worries, we'll send you reset instructions.</p>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf
            <div class="text-left">
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1">Email Address</label>
                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your email" required>
            </div>
            <button class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-md">
                Send Reset Link
            </button>
        </form>

        <a href="{{ route('login') }}" class="inline-block mt-6 text-sm font-bold text-slate-400 hover:text-slate-600">
            <i class="fas fa-arrow-left mr-2"></i> Back to Login
        </a>
    </div>
</div>
@endsection
