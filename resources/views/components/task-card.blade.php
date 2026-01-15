@props(['title', 'priority' => null, 'dueDate' => null, 'status' => null, 'attachmentsCount' => null])

<div class="bg-white p-4 rounded-xl border border-slate-200 hover:shadow-md transition cursor-pointer group">
    <div class="flex justify-between items-start mb-3">
        @if($priority)
            <span class="text-[10px] font-bold uppercase px-2 py-1 rounded {{ strtolower($priority) == 'high' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                {{ $priority }}
            </span>
        @endif

        <button class="text-slate-400 hover:text-slate-600 opacity-0 group-hover:opacity-100 transition" aria-label="Actions">
            <i class="fas fa-ellipsis-v"></i>
        </button>
    </div>
    
    <h4 class="font-semibold text-slate-800 mb-1 group-hover:text-blue-600 transition">{{ $title }}</h4>

    <div class="flex items-center text-xs text-slate-500 space-x-3 mt-4 pt-4 border-t border-slate-50">
        @if($dueDate)
            <span class="flex items-center"><i class="far fa-calendar-alt mr-1"></i> {{ $dueDate }}</span>
        @endif

        @if(!is_null($attachmentsCount))
            <span class="flex items-center"><i class="fas fa-paperclip mr-1"></i> {{ $attachmentsCount }}</span>
        @endif
    </div>
</div>