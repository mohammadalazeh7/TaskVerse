@extends('layouts.app')

@section('content')
<div class="flex h-[calc(100vh-140px)] bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-lg">
    <div class="flex-1 flex flex-col min-w-0">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold">DS</div>
                <div>
                    <h3 class="font-bold text-slate-800 leading-none">Design Squad Alpha</h3>
                    <span class="text-[10px] text-green-500 font-bold uppercase tracking-wider">8 Members Online</span>
                </div>
            </div>
            <div class="flex items-center space-x-4 text-slate-400">
                <button class="hover:text-blue-600 transition"><i class="fas fa-search"></i></button>
                <button class="hover:text-blue-600 transition"><i class="fas fa-ellipsis-v"></i></button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-slate-50/50 custom-scrollbar">
            <div class="flex items-start space-x-3 max-w-[80%]">
                <img src="https://i.pravatar.cc/150?u=1" class="w-8 h-8 rounded-full mt-1">
                <div>
                    <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm border border-slate-100">
                        <p class="text-sm text-slate-700 leading-relaxed">Hey team! Has anyone finished the wireframes for the new dashboard?</p>
                    </div>
                    <span class="text-[10px] text-slate-400 mt-1 ml-1 font-medium">Sarah Thompson • 10:30 AM</span>
                </div>
            </div>

            <div class="flex items-start justify-end space-x-3">
                <div class="max-w-[80%]">
                    <div class="bg-blue-600 text-white p-4 rounded-2xl rounded-tr-none shadow-md">
                        <p class="text-sm leading-relaxed">Yes Sarah, I just uploaded them to the "Project Alpha" task attachments. Check them out!</p>
                    </div>
                    <span class="text-[10px] text-slate-400 mt-1 mr-1 block text-right font-medium">Read • 10:32 AM</span>
                </div>
            </div>

            <div class="flex justify-center my-8">
                <div class="bg-blue-50 border border-blue-100 px-4 py-2 rounded-full text-[11px] font-bold text-blue-600 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i> User linked task <span class="underline mx-1 cursor-pointer">#TASK-402</span> to this chat
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border-t border-slate-100">
            <form class="flex items-center space-x-3 bg-slate-50 p-2 rounded-2xl border border-slate-200">
                <button type="button" class="w-10 h-10 text-slate-400 hover:text-blue-600 transition"><i class="fas fa-paperclip"></i></button>
                <input type="text" placeholder="Type your message here..." class="flex-1 bg-transparent border-none outline-none text-sm text-slate-700">
                <button type="button" class="w-10 h-10 text-slate-400 hover:text-yellow-500 transition"><i class="far fa-smile"></i></button>
                <button type="submit" class="w-10 h-10 bg-blue-600 text-white rounded-xl shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="hidden lg:flex w-72 border-l border-slate-100 flex-col bg-white">
        <div class="p-6 text-center border-b border-slate-50">
            <div class="w-20 h-20 bg-blue-600 rounded-3xl mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold shadow-xl">DS</div>
            <h4 class="font-bold text-slate-800">Design Squad Alpha</h4>
            <p class="text-xs text-slate-400 mt-1">Created Dec 12, 2025</p>
        </div>
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <div>
                <h5 class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-3">Shared Files</h5>
                <div class="space-y-2">
                    <div class="flex items-center p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                        <i class="far fa-file-pdf text-red-500 mr-3"></i>
                        <span class="text-xs font-medium text-slate-600 truncate">branding_v2.pdf</span>
                    </div>
                    <div class="flex items-center p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                        <i class="far fa-image text-blue-500 mr-3"></i>
                        <span class="text-xs font-medium text-slate-600 truncate">hero_section.png</span>
                    </div>
                </div>
            </div>
            
            <div>
                <h5 class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-3">Members (12)</h5>
                <div class="flex -space-x-2">
                    @foreach(range(1, 5) as $u)
                        <img src="https://i.pravatar.cc/150?u={{$u}}" class="w-8 h-8 rounded-full border-2 border-white shadow-sm">
                    @endforeach
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-400 border-2 border-white">+7</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection