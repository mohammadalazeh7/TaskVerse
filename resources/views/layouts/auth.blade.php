<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth') - TaskVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800">
        <div class="min-h-screen flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <div class="bg-gradient-to-r from-sky-600 to-indigo-600 rounded-2xl shadow-lg p-1 mb-6">
                    <div class="bg-white rounded-xl p-6">
                        <div class="mb-4 text-center">
                            <h1 class="text-2xl font-semibold">@yield('title')</h1>
                            @hasSection('subtitle')
                                <p class="text-sm text-slate-500">@yield('subtitle')</p>
                            @endif
                        </div>
                        @yield('content')
                    </div>
                </div>
            </div>
    </div>
    </body>
</html>
