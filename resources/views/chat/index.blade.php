@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="flex h-[calc(100vh-160px)] bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
    <div class="w-full md:w-80 lg:w-96 border-r border-slate-100 flex flex-col bg-slate-50/30">
        <div class="p-6 bg-white border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-4">Messages</h2>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" placeholder="Search conversations..." class="w-full pl-10 pr-4 py-2 bg-slate-100 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @foreach(range(1, 10) as $i)
            <a href="{{ route('chat.group', $i) }}" class="flex items-center p-4 hover:bg-white transition cursor-pointer border-b border-slate-50 relative group">
                <div class="relative flex-shrink-0">
                    <img src="https://i.pravatar.cc/150?u={{$i}}" class="w-12 h-12 rounded-2xl object-cover">
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></span>
                </div>
                <div class="ml-4 flex-1 overflow-hidden">
                    <div class="flex justify-between items-center mb-1">
                        <h4 class="font-bold text-slate-700 truncate">Design Squad Alpha</h4>
                        <span class="text-[10px] font-medium text-slate-400">12:45 PM</span>
                    </div>
                    <p class="text-xs text-slate-500 truncate italic">Sarah: I've updated the task mockups...</p>
                </div>
                @if($i == 1)
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 bg-blue-600 text-white text-[10px] flex items-center justify-center rounded-full font-bold">3</div>
                @endif
            </a>
            @endforeach
        </div>
    </div>

    <div class="hidden md:flex flex-1 items-center justify-center bg-white">
        <div class="text-center space-y-4">
            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto text-slate-200 text-4xl">
                <i class="fas fa-comments"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Your Conversations</h3>
                <p class="text-slate-400 text-sm">Select a group or person to start messaging</p>
            </div>
        </div>
    </div>
</div>
@endsection