@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
    <div class="p-8 border-b border-slate-50">
        <h2 class="text-2xl font-bold text-slate-800">Create New Task</h2>
    </div>

    <form action="{{ route('tasks.store') }}" method="POST" class="p-8 space-y-6">
        @csrf
        <div class="grid grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Task Title</label>
                <input type="text" name="title" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" placeholder="What needs to be done?">
            </div>
            
            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Priority</label>
                <select name="priority" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Due Date</label>
                <input type="date" name="due_date" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Assign to Group</label>
                <select name="group_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">No Group (Personal Task)</option>
                    {{-- Loop through groups --}}
                    @foreach($groups ?? [] as $group)
                        <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Assignees</label>
                <select name="assignees[]" multiple class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    {{-- Loop through users/friends/group members --}}
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400 mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple users.</p>
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Description</label>
                <textarea name="description" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Add more details..."></textarea>
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Subtasks</label>
                <div id="subtasks-container" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <input type="text" name="subtasks[]" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Subtask title...">
                        <button type="button" onclick="removeSubtask(this)" class="text-red-500 hover:text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="button" onclick="addSubtask()" class="mt-3 text-sm text-blue-600 font-bold hover:text-blue-700 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Subtask
                </button>
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-black uppercase text-slate-400 mb-2">Attachments</label>
                <input type="file" name="attachments[]" multiple class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
        </div>

        <div class="flex space-x-4 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition">Create Task</button>
            <a href="{{ route('tasks.index') }}" class="px-8 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition">Cancel</a>
        </div>
    </form>
</div>

<script>
    function addSubtask() {
        const container = document.getElementById('subtasks-container');
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2';
        div.innerHTML = `
            <input type="text" name="subtasks[]" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Subtask title...">
            <button type="button" onclick="removeSubtask(this)" class="text-red-500 hover:text-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        `;
        container.appendChild(div);
    }

    function removeSubtask(button) {
        button.parentElement.remove();
    }
</script>
@endsection