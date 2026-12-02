<!DOCTYPE html>
<html lang="en" data-theme="light" data-theme-ready="false">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <script>
        (() => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light' || savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        })();
    </script>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @yield('css')
    @stack('css')
</head>

<body class="font-sans antialiased min-h-screen flex flex-col bg-base-100 text-base-content">

    {{-- Navbar --}}
    <header class="navbar bg-base-100 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-4">
            <a href="/" class="text-xl font-bold">{{ config('app.name') }}</a>

            <nav class="hidden md:flex space-x-6">
                <a href="#features" class="hover:text-primary">Features</a>
                <a href="#pricing" class="hover:text-primary">Pricing</a>
                <a href="#contact" class="hover:text-primary">Contact</a>
            </nav>

            <div class="flex items-center space-x-3">
                <a href="/login" class="btn btn-ghost btn-sm" wire:navigate>Login</a>
                <a href="/register" class="btn btn-primary btn-sm">Get Started</a>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main id="main-content" class="flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Footer --}}
    <footer class="footer footer-center bg-base-200 text-base-content p-6 mt-10">
        <aside>
            <p>© {{ date('Y') }} {{ config('app.name') }} — All rights reserved.</p>
        </aside>
    </footer>

    @livewireScripts
    @yield('js')
    @stack('js')
</body>

</html>
