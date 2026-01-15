@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50">
            <h2 class="text-2xl font-bold text-slate-800">Create New Group</h2>
            <p class="text-slate-500 text-sm mt-1">Setup a workspace for your team collaboration.</p>
        </div>
        <form action="{{ route('groups.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            
            <div class="flex justify-center mb-6">
                <div class="relative group">
                    <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-300 border-2 border-dashed border-slate-300">
                        <i class="fas fa-users text-3xl"></i>
                    </div>
                    <label for="avatar" class="absolute inset-0 bg-black/40 rounded-2xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer text-white">
                        <span class="text-xs font-bold">Upload Logo</span>
                        <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Group Name</label>
                <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="e.g. Marketing Wizards" required>
            </div>
            
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Privacy</label>
                <select name="privacy" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="public">Public (Visible to everyone)</option>
                    <option value="private">Private (Invite only)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Description (Optional)</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="What is this group about?"></textarea>
            </div>

            <div class="pt-4 flex space-x-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition">Create Group</button>
                <a href="{{ route('groups.index') }}" class="px-8 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition text-center">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
