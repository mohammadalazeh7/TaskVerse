@extends('layouts.app')

@section('title', 'All Groups')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Workspace Groups</h1>
            <p class="text-slate-500 text-sm">Manage your teams and collaborative projects.</p>
        </div>
        <a href="{{ route('groups.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
            <i class="fas fa-plus-circle mr-2"></i> Create New Group
        </a>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 flex flex-wrap gap-4 items-center">
        <div class="relative flex-1 min-w-[250px]">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" placeholder="Search groups by name..." class="w-full pl-11 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <select class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-medium outline-none">
            <option>All Categories</option>
            <option>Development</option>
            <option>Design</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach(range(1, 6) as $i)
            <x-group-card name="Creative Team Alpha" membersCount="15" tasksCount="24" />
        @endforeach
    </div>
</div>
@endsection