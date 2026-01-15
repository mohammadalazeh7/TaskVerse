@extends('layouts.app')

@section('title', 'Main Dashboard')

@section('content')
<div class="max-w-[1600px] mx-auto">
    @include('dashboard.stats')

    <div class="grid grid-cols-12 gap-8">
        <div class="col-span-12 lg:col-span-8 space-y-6">
            @if(!empty($overdueTasks) && count($overdueTasks))
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-800">Overdue Tasks</h2>
                    <a href="{{ route('tasks.index', ['status' => 'overdue']) }}" class="text-blue-600 text-sm font-bold hover:underline">View all</a>
                </div>

                <div class="space-y-3">
                    @foreach($overdueTasks as $task)
                        <a href="{{ route('tasks.show', $task->id) }}" class="block">
                            <x-task-card 
                                title="{{ $task->title }}" 
                                priority="{{ $task->priority ?? '' }}" 
                                dueDate="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->diffForHumans() : '' }}" 
                                status="Overdue" 
                            />
                        </a>
                    @endforeach
                </div>
            @endif

            @if(!empty($upcomingTasks) && count($upcomingTasks))
                <div class="pt-6">
                    <h2 class="text-xl font-bold text-slate-800 mb-4">Upcoming This Week</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($upcomingTasks as $task)
                            <a href="{{ route('tasks.show', $task->id) }}" class="block">
                                <x-task-card 
                                    title="{{ $task->title }}" 
                                    priority="{{ $task->priority ?? '' }}" 
                                    dueDate="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d') : '' }}" 
                                    status="{{ $task->status ?? '' }}" 
                                />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-span-12 lg:col-span-4 space-y-8">
            @if(!empty($myGroups) && count($myGroups))
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-slate-800 text-lg">My Groups</h3>
                        <a href="{{ route('dashboard.my-groups') }}" class="text-blue-600 text-xs font-bold uppercase">View All</a>
                    </div>
                    <div class="space-y-4">
                        @foreach($myGroups as $group)
                            <a href="{{ route('groups.show', $group->id) }}" class="block">
                                <x-group-card 
                                    name="{{ $group->name ?? '' }}" 
                                    membersCount="{{ $group->members_count ?? ($group->members->count() ?? 0) }}" 
                                    tasksCount="{{ $group->tasks_count ?? ($group->tasks->count() ?? 0) }}" 
                                />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($progress) && is_array($progress))
                <div class="bg-[#1e293b] rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl">
                    <h4 class="text-lg font-bold mb-1">Your Progress</h4>
                    <p class="text-slate-400 text-xs mb-6">Weekly productivity score</p>
                    <div class="flex items-end justify-between h-32 px-2">
                        @foreach($progress['bars'] as $bar)
                            <div class="w-4 rounded-t-full" style="height: {{ $bar['height'] }}%; background-color: {{ $bar['color'] }}"></div>
                        @endforeach
                    </div>
                    <div class="mt-6 flex items-center justify-between">
                        <span class="text-3xl font-black">{{ $progress['score'] ?? '' }}</span>
                        @if(!empty($progress['trend']) && $progress['trend'] === 'up')
                            <i class="fas fa-arrow-trend-up text-green-400 text-xl"></i>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
