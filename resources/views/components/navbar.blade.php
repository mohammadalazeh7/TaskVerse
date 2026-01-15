<header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 shadow-sm">
    <div class="flex items-center flex-1">
        <div class="relative w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Search tasks, groups...">
        </div>
    </div>

    <div class="flex items-center space-x-4">
        <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full relative" title="Notifications">
            <i class="fas fa-bell"></i>
            @if(isset($notificationsCount) && $notificationsCount > 0)
                <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
            @endif
        </button>

        <div class="flex items-center space-x-3">
            @if(auth()->check())
                <a href="{{ route('profile.show') }}" class="flex items-center space-x-3">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="h-9 w-9 rounded-full object-cover" alt="{{ auth()->user()->name }}">
                    @else
                        <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-slate-700">{{ strtoupper(substr(auth()->user()->name ?? '', 0, 1)) }}</div>
                    @endif
                    <div class="hidden sm:block text-sm">
                        <div class="font-semibold">{{ auth()->user()->name }}</div>
                        @if(auth()->user()->email)
                            <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                        @endif
                    </div>
                </a>
            @endif
        </div>
    </div>
</header>