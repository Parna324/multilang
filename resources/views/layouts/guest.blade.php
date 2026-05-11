<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LocalLingua Bazaar') }}</title>
        <meta name="description" content="Multilingual marketplace login and registration portal.">
        <meta name="theme-color" content="#c9a27e">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|playfair-display:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased theme-luxe">
        <div class="min-h-screen bg-[var(--canvas)] text-[var(--ink)]">
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -left-24 top-10 h-64 w-64 rounded-full" style="background: radial-gradient(circle, rgba(143, 106, 73, 0.28), transparent 70%);"></div>
                <div class="absolute -right-20 bottom-0 h-72 w-72 rounded-full" style="background: radial-gradient(circle, rgba(126, 138, 82, 0.22), transparent 70%);"></div>
            </div>

            <main class="relative flex min-h-screen items-center justify-center px-4 py-12">
                <div class="absolute right-6 top-6 hidden items-center gap-2 sm:flex">
                    <div class="flex rounded-full p-1" style="border: 1px solid var(--line); background: rgba(255, 252, 248, 0.74);">
                        @foreach(config('languages', []) as $lang => $language)
                            <a href="{{ route('lang.switch', $lang) }}" title="{{ $language }}" class="rounded-full px-3 py-1.5 text-xs font-black transition" style="{{ app()->getLocale() === $lang ? 'background: linear-gradient(135deg, var(--brand), var(--brand-strong)); color: #fffaf5;' : 'color: var(--muted);' }}">
                                {{ strtoupper($lang) }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="w-full">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
