<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LocalLingua Bazaar') }}</title>
        <meta name="description" content="A multilingual marketplace for local products in English, Hindi, and Punjabi.">
        <meta name="theme-color" content="#c9a27e">
        <link rel="manifest" href="/manifest.webmanifest">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|playfair-display:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased theme-luxe">
        <div class="min-h-screen bg-[var(--canvas)] text-[var(--ink)] transition-colors duration-300">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            (() => {
                const root = document.documentElement;
                if (root.dataset.themeInit) {
                    return;
                }
                root.dataset.themeInit = '1';

                const lightTheme = {
                    '--canvas': '#f7efe5',
                    '--canvas-strong': '#efe2d1',
                    '--panel': 'rgba(255, 250, 244, 0.84)',
                    '--panel-strong': '#fff7ef',
                    '--ink': '#433126',
                    '--muted': '#796351',
                    '--line': 'rgba(126, 92, 63, 0.16)',
                    '--brand': '#8f6a49',
                    '--brand-strong': '#6f4f35',
                    '--accent': '#7e8a52',
                    '--gold': '#d7b285',
                    '--shadow': 'rgba(83, 54, 28, 0.12)',
                };

                const darkTheme = {
                    '--canvas': '#19130f',
                    '--canvas-strong': '#231a14',
                    '--panel': 'rgba(35, 26, 20, 0.9)',
                    '--panel-strong': '#2a1f18',
                    '--ink': '#f6efe7',
                    '--muted': '#c1ad9a',
                    '--line': 'rgba(255, 224, 196, 0.14)',
                    '--brand': '#d0a67c',
                    '--brand-strong': '#b98c64',
                    '--accent': '#8da06c',
                    '--gold': '#d9b48a',
                    '--shadow': 'rgba(0, 0, 0, 0.35)',
                };

                const applyTheme = (theme) => {
                    const vars = theme === 'dark' ? darkTheme : lightTheme;
                    Object.entries(vars).forEach(([key, value]) => {
                        root.style.setProperty(key, value);
                    });
                    root.dataset.theme = theme;
                    root.classList.toggle('dark', theme === 'dark');
                };

                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    applyTheme('dark');
                } else {
                    applyTheme('light');
                }

                const syncThemeIcon = () => {
                    document.querySelectorAll('[data-theme-icon]').forEach((icon) => {
                        icon.textContent = root.classList.contains('dark') ? '☀' : '☾';
                    });
                };

                const toggleTheme = () => {
                    const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
                    applyTheme(nextTheme);
                    localStorage.setItem('theme', nextTheme);
                    syncThemeIcon();
                };

                window.toggleTheme = toggleTheme;

                const bindThemeToggle = () => {
                    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                        if (button.dataset.themeManual) {
                            return;
                        }
                        if (button.dataset.themeBound) {
                            return;
                        }
                        button.dataset.themeBound = '1';
                        button.addEventListener('click', toggleTheme);
                    });
                    syncThemeIcon();
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', bindThemeToggle);
                } else {
                    bindThemeToggle();
                }
            })();
        </script>
    </body>
</html>
