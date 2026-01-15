{{-- resources/views/layouts/landing.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Studio Nexa – Next Gen Creative Studio' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-50">
    <div class="min-h-screen flex flex-col">

        {{-- NAVBAR --}}
        <header class="border-b border-slate-800 bg-slate-950/80 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-500/10 border border-indigo-400/40">
                        <span class="text-xs font-bold tracking-tight">SN</span>
                    </span>
                    <span class="font-semibold text-sm tracking-wide">Studio Nexa</span>
                </div>

                <nav class="flex items-center gap-4 text-xs text-slate-300">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <a href="{{ route('pricing') }}" class="hover:text-white">Pricing</a>

                    @auth
                        <a href="{{ route('projects.index') }}" class="hover:text-white">Portal Project</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                        <button type="submit">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        <a href="{{ route('register') }}">Get Started</a>
                    @endauth

                    @guest
                        <a href="{{ route('login') }}"
                           class="px-3 py-1 rounded-full border border-slate-600 text-[11px] hover:bg-slate-800">
                            Log in
                        </a>
                    @endguest
                </nav>
            </div>
        </header>

        {{-- KONTEN DINAMIS --}}
        <main class="flex-1">
            {{ $slot }}
        </main>

        {{-- FOOTER --}}
        <footer class="border-t border-slate-800 bg-slate-950/90">
            <div class="max-w-6xl mx-auto px-4 py-4 text-[11px] text-slate-500 flex justify-between">
                <span>© {{ date('Y') }} Studio Nexa. All rights reserved.</span>
                <span>Built with Laravel & Tailwind CSS.</span>
            </div>
        </footer>
    </div>
</body>
</html>
