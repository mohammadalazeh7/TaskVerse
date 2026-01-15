@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center px-2">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Notifications</h1>
            <p class="text-sm text-slate-500">Stay updated with your team activities.</p>
        </div>
        <button class="text-sm font-bold text-blue-600 hover:text-blue-700 bg-blue-50 px-4 py-2 rounded-xl transition">
            Mark all as read
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-100">
            @forelse(range(1, 6) as $i)
            <div class="p-6 flex items-start space-x-4 hover:bg-slate-50 transition relative group {{ $i < 3 ? 'bg-blue-50/30' : '' }}">
                @if($i < 3)
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600"></div>
                @endif
                
                <div class="w-12 h-12 rounded-2xl bg-white border border-slate-100 flex items-center justify-center text-xl shadow-sm">
                    @if($i % 2 == 0)
                        <i class="fas fa-tasks text-blue-500"></i>
                    @else
                        <i class="fas fa-comment-dots text-purple-500"></i>
                    @endif
                </div>

                <div class="flex-1">
                    <div class="flex justify-between">
                        <p class="text-sm text-slate-700 leading-relaxed">
                            <span class="font-bold text-slate-900">Sarah Thompson</span> assigned you to a new task: 
                            <span class="text-blue-600 font-medium">"Fix Mobile Navigation"</span>
                        </p>
                        <span class="text-[10px] font-bold text-slate-400 uppercase ml-4">2m ago</span>
                    </div>
                    <div class="mt-3 flex space-x-2">
                        <button class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-100">View Task</button>
                    </div>
                </div>
                
                <button class="opacity-0 group-hover:opacity-100 p-2 text-slate-300 hover:text-red-500 transition">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
            @empty
            <div class="p-20 text-center">
                <i class="fas fa-bell-slash text-4xl text-slate-100 mb-4"></i>
                <p class="text-slate-400 font-medium">No notifications yet</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection