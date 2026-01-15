@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50">
            <h2 class="text-2xl font-bold text-slate-800">Edit Group Settings</h2>
            <p class="text-slate-500 text-sm mt-1">Update your team workspace details.</p>
        </div>
        
        <form action="{{ route('groups.update', $group->id ?? 1) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf 
            @method('PUT')
            
            <div class="flex justify-center mb-6">
                <div class="relative group">
                    <img src="{{ $group->avatar ?? 'https://via.placeholder.com/150' }}" class="w-24 h-24 rounded-2xl border-2 border-slate-100 shadow-sm object-cover">
                    <label for="avatar" class="absolute inset-0 bg-black/40 rounded-2xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer text-white">
                        <span class="text-xs font-bold">Change Logo</span>
                        <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Group Name</label>
                <input type="text" name="name" value="{{ $group->name ?? 'Group Name' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>
            
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Privacy</label>
                <select name="privacy" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="public" {{ ($group->privacy ?? '') == 'public' ? 'selected' : '' }}>Public (Visible to everyone)</option>
                    <option value="private" {{ ($group->privacy ?? '') == 'private' ? 'selected' : '' }}>Private (Invite only)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2 ml-1">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $group->description ?? '' }}</textarea>
            </div>

            <div class="pt-4 flex space-x-3">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-slate-800 transition">Save Changes</button>
                <a href="{{ route('groups.show', $group->id ?? 1) }}" class="px-8 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition text-center">Cancel</a>
            </div>
        </form>
    </div>

    <div class="bg-red-50 rounded-3xl border border-red-100 p-8">
        <h3 class="text-red-800 font-bold">Danger Zone</h3>
        <p class="text-red-600/70 text-sm mt-1 mb-4">Once you delete a group, all its tasks and data will be permanently removed.</p>
        <form action="{{ route('groups.destroy', $group->id ?? 1) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this group?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-6 py-2 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700 transition">Delete Group Permanently</button>
        </form>
    </div>
</div>
@endsection
