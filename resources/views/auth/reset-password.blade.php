@extends('layouts.auth')

@section('title', 'Set New Password')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-md">
        <h2 class="text-xl font-bold text-slate-800 mb-6 text-center">Set New Password</h2>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <input type="hidden" name="email" value="{{ request()->query('email') ?? $request->input('email') }}">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1 ml-1">New Password</label>
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1 ml-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <button class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-200">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
