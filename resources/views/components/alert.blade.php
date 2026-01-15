@if(session('success'))
<div class="mb-4 flex items-center p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-sm">
    <i class="fas fa-check-circle mr-3"></i>
    <span class="text-sm font-medium">{{ session('success') }}</span>
</div>
@endif

@if($errors->any())
<div class="mb-4 flex items-center p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
    <i class="fas fa-exclamation-triangle mr-3"></i>
    <ul class="text-sm font-medium">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif