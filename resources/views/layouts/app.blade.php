<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@1,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b-2 border-gray-900">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">{{ $header }}</div>
            </header>
        @endisset

        <main class="flex-1 w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            @if (session('sucesso'))
                <div class="mb-6 rounded bg-green-100 text-green-800 px-4 py-3">{{ session('sucesso') }}</div>
            @endif
            @if (session('erro'))
                <div class="mb-6 rounded bg-red-100 text-red-800 px-4 py-3">{{ session('erro') }}</div>
            @endif

            {{ $slot }}
        </main>

        <footer class="bg-gray-900 text-gray-300 text-center text-sm py-6 px-4">
            &copy; {{ date('Y') }} Loja de Peças. Projeto académico.
        </footer>
    </div>
</body>
</html>
