<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'MinhaMarca')</title>

    {{-- Importa os assets via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-gray-50 text-gray-900">
    {{-- Header --}}
    @include('layouts.partials.header')

    {{-- Conteúdo principal --}}
    <main class="flex-grow container mx-auto px-6 py-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')
</body>
</html>
