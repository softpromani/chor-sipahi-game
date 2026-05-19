<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Chor Sipahi Game' }}</title>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen bg-slate-900 text-slate-100 selection:bg-indigo-500 selection:text-white">
        <main class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>
    </body>
</html>
