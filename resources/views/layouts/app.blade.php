<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — Buku Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .card { background: #fff; border-radius: 1.25rem; box-shadow: 0 10px 30px -12px rgba(30, 41, 82, .12); }
        .input { width: 100%; background: #f8fafc; border: 1px solid transparent; border-radius: .875rem; padding: .8rem 1rem; font-size: .9rem; outline: none; transition: all .2s; }
        .input:focus { background: #fff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, .12); }
        .label { display: block; font-size: .85rem; font-weight: 600; color: #334155; margin-bottom: .5rem; }
        @keyframes float { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
        @keyframes floatSlow { 0%,100% { transform: translateY(0) rotate(0) } 50% { transform: translateY(-6px) rotate(4deg) } }
        .float { animation: float 5s ease-in-out infinite; }
        .float-slow { animation: floatSlow 7s ease-in-out infinite; transform-origin: center; transform-box: fill-box; }
        @keyframes toast { 0% { opacity: 0; transform: translateY(-12px) } 8%, 88% { opacity: 1; transform: none } 100% { opacity: 0; transform: translateY(-12px); visibility: hidden } }
        .toast { animation: toast 4.5s ease forwards; }
    </style>
</head>
<body class="bg-[#eef1f8] text-slate-700 min-h-screen">

@php
    $activeEvent = request()->route('event');
    $activeEvent = $activeEvent instanceof \App\Models\Event ? $activeEvent : null;

    $nav = [
        ['Beranda', 'home', route('events.index'), request()->routeIs('events.index')],
        ['Buat Acara', 'plus', route('events.create'), request()->routeIs('events.create')],
    ];
    $eventNav = $activeEvent ? [
        ['Ringkasan', 'chart', route('events.show', $activeEvent), request()->routeIs('events.show')],
        ['Daftar Tamu', 'users', route('events.guests.index', $activeEvent), request()->routeIs('events.guests.index', 'events.guests.edit')],
        ['Tamu Datang', 'user-plus', route('events.guests.create', $activeEvent), request()->routeIs('events.guests.create')],
    ] : [];
@endphp

{{-- ===== Sidebar (desktop) ===== --}}
<aside class="hidden md:flex fixed inset-y-0 left-0 w-24 bg-white flex-col items-center py-6 z-30 shadow-[4px_0_24px_-12px_rgba(30,41,82,.12)]">
    <a href="{{ route('events.index') }}"
       class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/30 mb-10">
        <x-icon name="heart" class="w-5 h-5 text-white"/>
    </a>

    <nav class="flex flex-col gap-3">
        @foreach ($nav as [$label, $icon, $url, $active])
            @include('partials.nav-item')
        @endforeach
    </nav>

    @if ($eventNav)
        <div class="w-8 h-px bg-slate-200 my-6"></div>
        <nav class="flex flex-col gap-3">
            @foreach ($eventNav as [$label, $icon, $url, $active])
                @include('partials.nav-item')
            @endforeach
        </nav>
    @endif

    <form action="{{ route('logout') }}" method="POST" class="mt-auto">
        @csrf
        <button class="flex flex-col items-center gap-1 text-slate-400 hover:text-rose-500 transition">
            <x-icon name="logout" class="w-[22px] h-[22px]"/>
            <span class="text-[11px] font-medium">Keluar</span>
        </button>
    </form>
</aside>

<div class="md:pl-24">
    {{-- ===== Top bar ===== --}}
    <header class="sticky top-0 z-20 bg-[#eef1f8]/80 backdrop-blur-md px-4 sm:px-8 py-4 flex items-center gap-4">
        <form action="{{ route('events.index') }}" class="flex-1 max-w-xs">
            <label class="flex items-center gap-2 bg-white rounded-2xl px-4 py-2.5 shadow-sm">
                <input name="q" value="{{ request()->routeIs('events.index') ? request('q') : '' }}"
                       placeholder="Cari acara..." class="flex-1 min-w-0 bg-transparent outline-none text-sm placeholder:text-slate-400">
                <x-icon name="search" class="w-4 h-4 text-slate-400"/>
            </label>
        </form>

        <div class="hidden lg:flex items-center gap-2 text-sm text-slate-500 mx-auto">
            <x-icon name="calendar" class="w-4 h-4"/>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>

        <div class="flex items-center gap-3 ml-auto">
            <div class="text-right hidden sm:block leading-tight">
                <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-400">Administrator</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-orange-300 text-white font-bold flex items-center justify-center ring-4 ring-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </header>

    <main class="px-4 sm:px-8 pt-2 pb-28 md:pb-12 max-w-7xl">
        @yield('content')
    </main>
</div>

{{-- ===== Bottom nav (HP) ===== --}}
<nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-100 flex justify-around py-2">
    @foreach (array_merge($nav, $eventNav) as [$label, $icon, $url, $active])
        <a href="{{ $url }}" class="flex flex-col items-center gap-0.5 px-2 py-1 text-[10px] font-medium {{ $active ? 'text-blue-600' : 'text-slate-400' }}">
            <x-icon :name="$icon" class="w-5 h-5"/>{{ $label }}
        </a>
    @endforeach
</nav>

{{-- ===== Notifikasi ===== --}}
@if (session('success'))
    <div class="toast fixed top-5 right-5 z-50 flex items-center gap-3 bg-white rounded-2xl shadow-2xl shadow-slate-400/20 pl-3 pr-5 py-3 max-w-sm">
        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center">
            <x-icon name="check" class="w-5 h-5"/>
        </span>
        <p class="text-sm font-medium text-slate-700">{{ session('success') }}</p>
    </div>
@endif

</body>
</html>