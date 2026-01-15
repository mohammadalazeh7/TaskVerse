@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-800">Global Tasks Board</h1>
        <div class="flex space-x-2">
            <a href="{{ route('tasks.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-sm hover:bg-blue-700 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> New Task
            </a>
            <button class="bg-white border p-2 rounded-lg text-slate-500 hover:bg-slate-50"><i class="fas fa-th-large"></i></button>
            <button class="bg-white border p-2 rounded-lg text-slate-500 hover:bg-slate-50"><i class="fas fa-list"></i></button>
        </div>
    </div>

    <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-wrap gap-4 items-center justify-between bg-white p-4 rounded-2xl border border-slate-200">
        <div class="flex gap-2">
            <a href="{{ route('tasks.index') }}" class="px-4 py-2 {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }} rounded-xl text-sm font-bold cursor-pointer">All</a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['status' => 'In Progress'])) }}" class="px-4 py-2 {{ request('status') == 'In Progress' ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }} rounded-xl text-sm font-bold cursor-pointer">In Progress</a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['status' => 'Completed'])) }}" class="px-4 py-2 {{ request('status') == 'Completed' ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }} rounded-xl text-sm font-bold cursor-pointer">Completed</a>
        </div>
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Find task..." class="pl-10 pr-4 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500 w-64">
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($tasks ?? [] as $task)
            <a href="{{ route('tasks.show', $task->id) }}" class="block">
                <x-task-card 
                    title="{{ $task->title }}" 
                    priority="{{ $task->priority }}" 
                    dueDate="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d') : 'No Date' }}" 
                    status="{{ $task->status }}" 
                />
            </a>
        @empty
            <div class="col-span-full text-center py-12 text-slate-400">
                <i class="fas fa-tasks text-4xl mb-3 opacity-20"></i>
                <p>No tasks found. <a href="{{ route('tasks.create') }}" class="text-blue-600 font-bold hover:underline">Create one?</a></p>
            </div>
        @endforelse
    </div>
    
    @if(isset($tasks) && method_exists($tasks, 'links'))
        <div class="mt-6">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
