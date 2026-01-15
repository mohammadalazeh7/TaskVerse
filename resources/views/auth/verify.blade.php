@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md text-center border border-gray-100">
        <div class="mb-8 relative flex justify-center">
            <div class="absolute inset-0 bg-blue-100 scale-150 rounded-full opacity-20 animate-ping"></div>
            <div class="relative w-20 h-20 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-3xl shadow-lg shadow-blue-200">
                <i class="fas fa-envelope-open-text"></i>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-slate-800">Check Your Email</h2>
        <p class="text-slate-500 text-sm mt-3 leading-relaxed">
            We've sent a verification link to your email address. Please click the link to activate your TaskVerse account.
        </p>

        @if (session('resent'))
            <div class="mt-4 p-3 bg-green-50 text-green-700 text-xs font-semibold rounded-xl border border-green-100">
                <i class="fas fa-check-circle mr-1"></i> A new verification link has been sent!
            </div>
        @endif

        <div class="mt-10 space-y-4">
            <a href="https://mail.google.com" target="_blank" class="w-full flex items-center justify-center bg-slate-900 text-white font-bold py-3 rounded-xl hover:bg-slate-800 transition shadow-md">
                Open Mail App <i class="fas fa-external-link-alt ml-2 text-xs"></i>
            </a>

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <p class="text-xs text-slate-400">
                    Didn't receive the email? 
                    <button type="submit" class="text-blue-600 font-bold hover:underline focus:outline-none">
                        Resend Link
                    </button>
                </p>
            </form>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-50">
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="text-xs font-bold text-slate-400 hover:text-red-500 transition">
                <i class="fas fa-sign-out-alt mr-1"></i> Use another account? Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</div>
@endsection
