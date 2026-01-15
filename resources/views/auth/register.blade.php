@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-slate-100">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-slate-800">Create Account</h1>
            <p class="text-slate-400 text-sm mt-2">Join TaskVerse and start organizing</p>
        </div>

        <div class="flex p-1 bg-slate-100 rounded-xl mb-8">
            <a href="{{ route('login') }}" class="flex-1 py-2 text-sm font-medium text-slate-500 text-center hover:text-slate-700">Login</a>
            <button class="flex-1 py-2 text-sm font-bold bg-white rounded-lg shadow-sm text-blue-600">Register</button>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1 tracking-widest">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-5 py-4 rounded-2xl border bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all @error('name') border-red-500 @else border-slate-200 @enderror" placeholder="John Doe" required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1 tracking-widest">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-5 py-4 rounded-2xl border bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all @error('email') border-red-500 @else border-slate-200 @enderror" placeholder="john@example.com" required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1 tracking-widest">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all @error('phone_number') border-red-500 @enderror" placeholder="+1234567890">
                @error('phone_number')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1 tracking-widest">Password</label>
                    <input type="password" name="password" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all @error('password') border-red-500 @enderror" required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1 tracking-widest">Confirm</label>
                    <input type="password" name="password_confirmation" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all" required>
                </div>
            </div>

            <div class="flex items-center space-x-3 py-2">
                <input type="checkbox" id="terms" name="terms" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" required>
                <label for="terms" class="text-sm text-slate-500 cursor-pointer">I agree to the <span class="text-blue-600 font-bold">Terms & Conditions</span></label>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform active:scale-[0.98]">
                Create Account
            </button>
        </form>

        <div class="mt-8 relative">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
            <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-slate-400 font-semibold">Or create account with</span></div>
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

        <p class="text-center text-sm text-slate-500 mt-8">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Log In</a>
        </p>
    </div>
</div>
@endsection
