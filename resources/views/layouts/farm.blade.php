<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Reyza's Farm — Sistem Manajemen Peternakan & Pakan Ternak")</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex flex-col">
    <header class="bg-emerald-950 text-white border-b-4 border-amber-500 shadow">
        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <svg class="w-14 h-14 shrink-0" viewBox="0 0 64 64" fill="none">
                    <rect width="64" height="64" rx="16" fill="#d97706"/>
                    <path d="M12 33L32 14L52 33V52H12V33Z" fill="#fef3c7"/>
                    <path d="M26 52V37H38V52" fill="#064e3b"/>
                    <circle cx="32" cy="27" r="4" fill="#065f46"/>
                    <path d="M16 48H48" stroke="#92400e" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-amber-300">Reyza's Farm</h1>
                    <p class="text-emerald-200 text-xs md:text-sm">Sistem Manajemen Peternakan & Pakan Ternak • Laravel 9 OOP</p>
                </div>
            </div>

            @auth
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <a href="{{ route('farm.dashboard') }}"
                       class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('farm.dashboard') ? 'bg-amber-500 text-stone-950' : 'bg-emerald-900 text-emerald-100 hover:bg-emerald-800' }}">
                        Dashboard & CRUD
                    </a>
                    <a href="{{ route('farm.report') }}"
                       class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('farm.report') ? 'bg-amber-500 text-stone-950' : 'bg-emerald-900 text-emerald-100 hover:bg-emerald-800' }}">
                        Laporan Rekap
                    </a>
                    <span class="bg-emerald-900 border border-emerald-700 px-3 py-1.5 rounded-lg text-xs">
                        {{ auth()->user()->name }} • <strong>{{ strtoupper(auth()->user()->role) }}</strong>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs px-3 py-2 rounded-lg">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="max-w-7xl w-full mx-auto px-4 py-8 flex-1 space-y-8">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-950 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-100 border border-rose-300 text-rose-950 px-4 py-3 rounded-xl text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-stone-900 text-stone-300 text-xs py-4 mt-10">
        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-between gap-2">
            <span>Reyza's Farm • Repository: <code>pbo-laravel-09-peternakan</code></span>
            <span>Pemrograman Berorientasi Objek (Laravel 9)</span>
        </div>
    </footer>
</body>
</html>