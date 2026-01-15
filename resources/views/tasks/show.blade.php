@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-8 border-b border-slate-100 flex justify-between items-start bg-slate-50/30">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                @php
                    $priorityColors = [
                        'High' => 'bg-red-100 text-red-600',
                        'Medium' => 'bg-orange-100 text-orange-600',
                        'Low' => 'bg-green-100 text-green-600'
                    ];
                    $priorityClass = $priorityColors[$task->priority] ?? 'bg-slate-100 text-slate-600';
                @endphp
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $priorityClass }}">{{ $task->priority }} Priority</span>
                <span class="text-slate-400 text-sm italic">#TASK-{{ $task->id }}</span>
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-blue-50 text-blue-600">{{ $task->status }}</span>
            </div>
            <h1 class="text-3xl font-bold text-slate-800">{{ $task->title }}</h1>
            <p class="text-slate-500 mt-2 flex items-center text-sm">
                <i class="far fa-calendar-alt mr-2"></i> Created on {{ $task->created_at->format('M d, Y') }} 
                @if($task->due_date)
                    • <i class="far fa-clock ml-4 mr-2"></i> Deadline: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                @endif
            </p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('tasks.edit', $task->id) }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition">Edit</a>
            
            @if($task->status !== 'Completed')
            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="Completed">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-blue-100 hover:bg-blue-700 transition">Complete Task</button>
            </form>
            @else
            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="In Progress">
                <button type="submit" class="px-5 py-2.5 bg-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-300 transition">Reopen Task</button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-12">
        <div class="col-span-12 lg:col-span-8 p-8 space-y-8 border-r border-slate-100">
            <section>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Description</h3>
                <p class="text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $task->description ?? 'No description provided.' }}
                </p>
            </section>

            <section>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Subtasks ({{ $task->subtasks->count() }})</h3>
                <div class="space-y-3">
                    @forelse($task->subtasks as $subtask)
                    <div class="flex items-center p-4 rounded-2xl border border-slate-100 hover:bg-slate-50 transition cursor-pointer group">
                        <form action="{{ route('subtasks.toggle', $subtask->id ?? 0) }}" method="POST" id="subtask-form-{{ $subtask->id }}">
                            @csrf
                            @method('PATCH')
                            <input type="checkbox" onchange="document.getElementById('subtask-form-{{ $subtask->id }}').submit()" class="w-5 h-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500" {{ $subtask->is_completed ? 'checked' : '' }}>
                        </form>
                        <span class="ml-4 text-sm font-medium text-slate-700 group-hover:text-blue-600 {{ $subtask->is_completed ? 'line-through text-slate-400' : '' }}">{{ $subtask->title }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 italic">No subtasks.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Attachments ({{ $task->attachments->count() ?? 0 }})</h3>
                <div class="grid grid-cols-2 gap-4">
                     @forelse($task->attachments ?? [] as $attachment)
                        <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="flex items-center p-3 rounded-xl border border-slate-200 hover:bg-blue-50 hover:border-blue-200 transition group">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="ml-3 overflow-hidden">
                                <p class="text-sm font-bold text-slate-700 truncate group-hover:text-blue-700">{{ basename($attachment->file_path) }}</p>
                                <p class="text-[10px] text-slate-400 uppercase">{{ $attachment->created_at->format('M d') }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-slate-400 italic col-span-2">No attachments.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-span-12 lg:col-span-4 p-8 bg-slate-50/50 space-y-8">
            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Assigned To</h3>
                <div class="space-y-3">
                    @forelse($task->assignments as $assignment)
                    <div class="flex items-center p-3 bg-white rounded-2xl border border-slate-100">
                        <img src="{{ $assignment->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($assignment->user->name) }}" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                        <div class="ml-3">
                            <p class="text-sm font-bold text-slate-700">{{ $assignment->user->name }}</p>
                            <p class="text-[10px] text-slate-400 uppercase font-black">{{ $assignment->status }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 italic">No assignees.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Project Group</h3>
                @if($task->group)
                <div class="flex items-center space-x-3 text-blue-600 font-bold">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-xs">
                        @if($task->group->avatar)
                            <img src="{{ Storage::url($task->group->avatar) }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            {{ strtoupper(substr($task->group->name, 0, 2)) }}
                        @endif
                    </div>
                    <a href="{{ route('groups.show', $task->group->id) }}" class="hover:underline cursor-pointer">{{ $task->group->name }}</a>
                </div>
                @else
                <p class="text-sm text-slate-400 italic">Personal Task</p>
                @endif
            </div>

            <div class="pt-6 border-t border-slate-200">
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-3 text-red-500 font-bold text-xs uppercase tracking-widest hover:bg-red-50 rounded-xl transition">
                        <i class="fas fa-trash-alt mr-2"></i> Delete Task
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
