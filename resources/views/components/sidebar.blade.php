<aside class="hidden md:flex md:flex-shrink-0 w-64 bg-[#1e293b] text-white">
    <div class="flex flex-col w-full">
        <div class="flex items-center h-16 px-6 bg-[#0f172a]">
            <i class="fas fa-layer-group text-blue-500 text-2xl mr-3"></i>
            <span class="text-xl font-bold tracking-tight">TaskVerse</span>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            <a href="#" class="flex items-center px-4 py-3 text-sm font-medium bg-blue-600 rounded-lg">
                <i class="fas fa-home mr-3"></i> Main Dashboard
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition">
                <i class="fas fa-tasks mr-3"></i> My Tasks
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition">
                <i class="fas fa-users mr-3"></i> My Groups
            </a>
            <a href="{{ route('chat.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition">
                <i class="fas fa-comment mr-3"></i> Chat Window
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition">
                <i class="fas fa-bell mr-3"></i> Notifications
            </a>
        </nav>

        @if(auth()->check())
            <div class="p-4 border-t border-slate-700">
                <a href="{{ route('profile.show') }}" class="flex items-center p-2 rounded-lg hover:bg-slate-800 transition">
                    @if(auth()->user()->avatar)
                        <img class="h-9 w-9 rounded-full border border-slate-600 object-cover" src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}">
                    @else
                        <div class="h-9 w-9 rounded-full border border-slate-600 bg-slate-700 flex items-center justify-center text-white">{{ strtoupper(substr(auth()->user()->name ?? '', 0, 1)) }}</div>
                    @endif
                    <div class="ml-3 overflow-hidden">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        @if(auth()->user()->status)
                            <p class="text-xs text-slate-500 truncate">{{ ucfirst(auth()->user()->status) }}</p>
                        @endif
                    </div>
                </a>
            </div>
        @endif
    </div>
</aside>