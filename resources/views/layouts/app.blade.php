<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskVerse - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="flex h-screen overflow-hidden">
        @include('components.sidebar')

        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">
            @include('components.navbar')

            <main class="flex-1 relative overflow-y-auto focus:outline-none p-6">
                @include('components.alert')
                @yield('content')
            </main>

            @include('components.footer')
        </div>
    </div>
</body>
</html>