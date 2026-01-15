@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Personal Information</h2>
            <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-blue-600 hover:underline">Security Settings</a>
        </div>
        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PATCH')
            
            <div class="flex justify-center mb-8">
                <div class="relative group">
                    @if(auth()->user() && auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="w-24 h-24 rounded-3xl border-2 border-slate-100 shadow-md object-cover">
                    @else
                        <div class="w-24 h-24 rounded-3xl border-2 border-slate-100 shadow-md bg-slate-100 flex items-center justify-center text-2xl text-slate-700">
                            {{ strtoupper(substr(auth()->user()->name ?? '', 0, 1)) }}
                        </div>
                    @endif
                    <label for="avatar" class="absolute inset-0 bg-black/40 rounded-3xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer text-white">
                        <i class="fas fa-camera"></i>
                        <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', auth()->user()->phone_number ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="+1234567890">
                </div>

                <div class="col-span-2">
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Bio</label>
                    <textarea name="bio" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="">{{ old('bio', auth()->user()->bio ?? '') }}</textarea>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-50 flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl shadow-lg hover:bg-blue-700 transition">Save Changes</button>
                <a href="{{ route('profile.show') }}" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl text-center hover:bg-slate-200 transition">Cancel</a>
            </div>
        </form>
        <div class="p-8 border-t border-slate-50 mt-6">
            <form action="{{ route('profile.disable') }}" method="POST" onsubmit="return confirm('Are you sure you want to disable your account?');">
                @csrf
                <button type="submit" class="w-full text-left text-sm text-amber-700 bg-amber-50 px-4 py-3 rounded-xl">Disable Account</button>
            </form>

            <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('This will permanently delete your account. Continue?');" class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full text-left text-sm text-red-700 bg-red-50 px-4 py-3 rounded-xl">Delete Account</button>
            </form>
        </div>
    </div>
</div>
@endsection
