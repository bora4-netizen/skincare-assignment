<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Skincare' }} - {{ config('app.name', 'Skincare') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-brown font-sans antialiased">
    <div class="min-h-screen">
        <header class="border-b border-beige/80 bg-white/70 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-sage/20 text-sage">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path d="M12 2C8.5 6 6 9.5 6 13a6 6 0 1 0 12 0c0-3.5-2.5-7-6-10Zm0 15a4 4 0 0 1-4-4c0-2.1 1.4-4.5 4-7.7 2.6 3.2 4 5.6 4 7.7a4 4 0 0 1-4 4Z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-lg font-semibold leading-tight tracking-tight text-brown">GlowCare</p>
                        <p class="text-xs text-brown/60">Simple skincare, thoughtfully chosen</p>
                    </div>
                </a>

                <nav class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
                    <a href="{{ route('home') }}" class="rounded-md px-3 py-2 transition {{ request()->routeIs('home') ? 'bg-sage/15 text-brown' : 'text-brown/70 hover:bg-beige/60 hover:text-brown' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="rounded-md px-3 py-2 transition {{ request()->routeIs('products.index') ? 'bg-sage/15 text-brown' : 'text-brown/70 hover:bg-beige/60 hover:text-brown' }}">Products</a>
                    <a href="{{ route('products.create') }}" class="rounded-md px-3 py-2 transition {{ request()->routeIs('products.create') ? 'bg-sage/15 text-brown' : 'text-brown/70 hover:bg-beige/60 hover:text-brown' }}">Add Product</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-sage/30 bg-sage/10 px-4 py-3 text-sm text-brown">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-beige/80 bg-white/40">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-brown/60 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} GlowCare. All rights reserved.</p>
                <p>Built with Laravel &amp; Tailwind CSS.</p>
            </div>
        </footer>
    </div>
</body>
</html>
