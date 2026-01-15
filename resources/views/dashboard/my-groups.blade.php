@extends('layouts.app')

@section('title', 'My Groups')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-black text-slate-800">My Workspace Groups</h2>
    <button class="px-6 py-3 bg-slate-900 text-white rounded-2xl text-sm font-bold hover:bg-slate-800 transition shadow-xl">
        <i class="fas fa-users-plus mr-2"></i> Create Group
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach(range(1, 6) as $group)
    <div class="bg-white rounded-3xl border border-slate-100 p-8 hover:shadow-2xl transition-all group relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <i class="fas fa-ellipsis-h text-slate-200 group-hover:text-slate-400"></i>
        </div>
        
        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-lg shadow-blue-100 flex items-center justify-center text-white text-2xl font-black mb-6">
            {{ substr("Group Name", 0, 1) }}
        </div>
        
        <h3 class="text-xl font-bold text-slate-800 mb-2">Development Team</h3>
        <p class="text-sm text-slate-500 leading-relaxed mb-8">Dedicated workspace for all backend and database optimizations tasks.</p>
        
        <div class="flex items-center justify-between border-t border-slate-50 pt-6">
            <div class="flex -space-x-2">
                @foreach(range(1, 4) as $u)
                    <img src="https://i.pravatar.cc/100?u={{$u}}" class="w-8 h-8 rounded-full border-2 border-white shadow-sm">
                @endforeach
                <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 text-[10px] flex items-center justify-center font-bold text-slate-400">+5</div>
            </div>
            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-lg">12 Tasks</span>
        </div>
        
        <a href="#" class="mt-6 block text-center py-3 bg-slate-50 rounded-xl text-slate-600 text-sm font-bold hover:bg-blue-600 hover:text-white transition-colors">
            Enter Workspace
        </a>
    </div>
    @endforeach
</div>
@endsection