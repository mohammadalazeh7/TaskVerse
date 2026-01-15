@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-700"></div>
        <div class="px-8 pb-8 -mt-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="flex items-center space-x-6">
                    @if(auth()->user() && auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="w-32 h-32 rounded-3xl border-4 border-white shadow-xl bg-white object-cover">
                    @else
                        <div class="w-32 h-32 rounded-3xl border-4 border-white shadow-xl bg-white flex items-center justify-center text-4xl font-bold text-slate-700">
                            {{ strtoupper(substr(auth()->user()->name ?? '', 0, 1)) }}
                        </div>
                    @endif
                    <div class="mb-2">
                        <h1 class="text-2xl font-bold text-slate-800">{{ auth()->user()->name ?? '' }}</h1>
                        @if(auth()->user() && auth()->user()->bio)
                            <p class="text-slate-500 font-medium">{{ auth()->user()->bio }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex space-x-3 mb-2">
                    <a href="{{ route('profile.edit') }}" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl font-bold text-sm shadow-lg shadow-slate-200 hover:bg-slate-800 transition">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200">
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Contact Info</h3>
                <div class="space-y-4">
                    <div class="flex items-center text-sm text-slate-600"><i class="fas fa-envelope w-6 text-blue-500"></i> {{ auth()->user()->email ?? 'email@example.com' }}</div>
                    @if(auth()->user()->phone_number)
                    <div class="flex items-center text-sm text-slate-600"><i class="fas fa-phone w-6 text-blue-500"></i> {{ auth()->user()->phone_number }}</div>
                    @endif
                    <div class="flex items-center text-sm text-slate-600"><i class="fas fa-calendar-alt w-6 text-blue-500"></i> Joined {{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'Recently' }}</div>
                </div>
            </div>
        </div>

        <div class="md:col-span-2 bg-white p-8 rounded-3xl border border-slate-200">
            <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-6">Recent Activity</h3>
            <div class="space-y-6 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-px before:bg-slate-100">
                @if(isset($activities) && $activities->count())
                    @foreach($activities as $act)
                        <div class="relative pl-8 flex items-center justify-between">
                            <div class="absolute left-1.5 top-2 w-3 h-3 bg-blue-500 rounded-full border-2 border-white"></div>
                            <div>
                                <p class="text-sm text-slate-700 font-medium">{{ ucfirst(str_replace('_', ' ', $act->action)) }}</p>
                                <p class="text-[10px] text-slate-400 uppercase font-bold mt-1">{{ $act->created_at->diffForHumans() }}</p>
                                @if($act->meta)
                                    <p class="text-xs text-slate-400 mt-1">{{ $act->meta }}</p>
                                @endif
                            </div>
                            <i class="fas fa-chevron-right text-slate-200 text-xs"></i>
                        </div>
                    @endforeach
                @else
                    <div class="text-sm text-slate-500">No recent activity.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
