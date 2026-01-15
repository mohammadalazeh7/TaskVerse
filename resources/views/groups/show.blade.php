@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <div class="flex flex-col md:flex-row justify-between gap-6">
            <div class="flex items-start space-x-6">
                <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-xl overflow-hidden">
                    @if($group->avatar)
                        <img src="{{ Storage::url($group->avatar) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($group->name, 0, 2)) }}
                    @endif
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">{{ $group->name }}</h1>
                    <p class="text-slate-500 mt-1 max-w-lg">{{ $group->description ?? 'No description provided.' }}</p>
                    <div class="flex items-center mt-4 space-x-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest"><i class="fas fa-user-shield mr-1"></i> Owner: {{ $group->owner->name ?? 'Unknown' }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest"><i class="fas fa-calendar-alt mr-1"></i> Created {{ $group->created_at->format('M Y') }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest"><i class="fas fa-lock{{ $group->privacy == 'public' ? '-open' : '' }} mr-1"></i> {{ ucfirst($group->privacy) }}</span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-2 h-fit">
                @if(auth()->id() == $group->owner_id)
                    <a href="{{ route('groups.edit', $group->id) }}" class="p-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition" title="Edit Group"><i class="fas fa-edit"></i></a>
                    <a href="{{ route('groups.invite', $group->id) }}" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-slate-800 transition">Add Member</a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-bold text-slate-800 mb-6 flex justify-between items-center">
                    Members <span class="text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded">{{ $group->members->count() }} Members</span>
                </h3>
                <div class="space-y-4 max-h-96 overflow-y-auto">
                    @foreach($group->members as $member)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $member->avatar ? Storage::url($member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name) }}" class="w-10 h-10 rounded-full border">
                            <div>
                                <p class="text-sm font-bold text-slate-700">{{ $member->name }}</p>
                                <p class="text-[10px] text-slate-400 uppercase font-black">{{ $member->pivot->role ?? 'Member' }}</p>
                            </div>
                        </div>
                        @if(auth()->id() == $group->owner_id && $member->id != auth()->id())
                        <form action="{{ route('groups.removeMember', [$group->id, $member->id]) }}" method="POST" onsubmit="return confirm('Remove this member?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-300 hover:text-red-500"><i class="fas fa-sign-out-alt"></i></button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-8 space-y-4">
            <div class="flex justify-between items-center px-2">
                <h3 class="font-bold text-slate-800 text-xl">Active Group Tasks</h3>
                <a href="{{ route('tasks.create', ['group_id' => $group->id]) }}" class="text-blue-600 text-sm font-bold hover:underline">+ New Task</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($group->tasks as $task)
                <a href="{{ route('tasks.show', $task->id) }}" class="block">
                    <x-task-card 
                        title="{{ $task->title }}" 
                        priority="{{ $task->priority }}" 
                        dueDate="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d') : 'No Date' }}" 
                        status="{{ $task->status }}" 
                    />
                </a>
                @empty
                <div class="col-span-2 text-center py-12 text-slate-400 border-2 border-dashed border-slate-200 rounded-2xl">
                    <i class="fas fa-tasks text-4xl mb-3 opacity-20"></i>
                    <p>No tasks in this group yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
