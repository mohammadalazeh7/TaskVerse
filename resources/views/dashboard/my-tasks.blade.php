@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h2 class="text-xl font-bold text-slate-800">Tasks Management</h2>
        <div class="flex space-x-2">
            <form action="{{ route('dashboard.my-tasks') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tasks..." class="px-4 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500 w-64">
                <button type="submit" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-slate-200">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 flex items-center">
                <i class="fas fa-plus mr-2"></i> New
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black uppercase text-slate-400 tracking-widest border-b">
                    <th class="px-8 py-4">Task Information</th>
                    <th class="px-6 py-4">Priority</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tasks ?? [] as $task)
                <tr class="hover:bg-slate-50 transition group">
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <form action="{{ route('tasks.update', $task->id) }}" method="POST" id="complete-form-{{ $task->id }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="{{ $task->status == 'Completed' ? 'In Progress' : 'Completed' }}">
                                <input type="checkbox" onchange="document.getElementById('complete-form-{{ $task->id }}').submit()" class="w-5 h-5 rounded-lg border-slate-300 text-blue-600 mr-4 focus:ring-blue-500 transition" {{ $task->status == 'Completed' ? 'checked' : '' }}>
                            </form>
                            <div>
                                <a href="{{ route('tasks.show', $task->id) }}" class="text-sm font-bold text-slate-700 hover:text-blue-600 {{ $task->status == 'Completed' ? 'line-through text-slate-400' : '' }}">{{ $task->title }}</a>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    @if($task->due_date)
                                        <i class="far fa-calendar mr-1"></i> Due {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                    @else
                                        No Due Date
                                    @endif
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        @php
                            $priorityColors = [
                                'High' => 'bg-red-100 text-red-600',
                                'Medium' => 'bg-orange-100 text-orange-600',
                                'Low' => 'bg-green-100 text-green-600'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $priorityColors[$task->priority] ?? 'bg-slate-100 text-slate-600' }}">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-5">
                        <span class="flex items-center text-xs font-bold {{ $task->status == 'Completed' ? 'text-green-600' : 'text-slate-600 italic' }}">
                            @if($task->status == 'In Progress')
                                <i class="fas fa-circle-notch animate-spin mr-2 text-blue-500"></i>
                            @elseif($task->status == 'Completed')
                                <i class="fas fa-check-circle mr-2 text-green-500"></i>
                            @else
                                <i class="far fa-circle mr-2 text-slate-400"></i>
                            @endif
                            {{ $task->status }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('tasks.show', $task->id) }}" class="p-2 text-slate-300 hover:text-blue-600 transition"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="p-2 text-slate-300 hover:text-orange-500 transition"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete task?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-slate-300 hover:text-red-500 transition"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="4" class="p-20 text-center text-slate-400">No tasks found. <a href="{{ route('tasks.create') }}" class="text-blue-600 font-bold hover:underline">Create one now!</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if(isset($tasks) && method_exists($tasks, 'links'))
        <div class="p-6 border-t border-slate-100">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
