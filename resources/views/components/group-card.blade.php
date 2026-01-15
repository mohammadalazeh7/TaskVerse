@props(['name' => null, 'membersCount' => null, 'tasksCount' => null])

<div class="flex items-center p-4 bg-white rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
    <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-white font-bold shadow-sm">
        @if($name)
            {{ strtoupper(substr($name, 0, 2)) }}
        @endif
    </div>
    <div class="ml-4 flex-1">
        @if($name)
            <h5 class="font-bold text-slate-800">{{ $name }}</h5>
        @endif
        <p class="text-xs text-slate-500">
            @if(!is_null($membersCount))
                {{ $membersCount }} Members
            @endif
            @if(!is_null($membersCount) && !is_null($tasksCount))
                •
            @endif
            @if(!is_null($tasksCount))
                {{ $tasksCount }} Active Tasks
            @endif
        </p>
    </div>
    <i class="fas fa-chevron-right text-slate-300"></i>
</div>