@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2 class="text-xl font-bold text-slate-800">Change Password</h2>
            <p class="text-sm text-slate-400">Update your account security</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Current Password</label>
                <input type="password" name="current_password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">New Password</label>
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-slate-800 transition mt-4">
                Update Security Credentials
            </button>
        </form>
    </div>
</div>
@endsection
