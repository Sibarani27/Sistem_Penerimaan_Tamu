@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php
    $jam  = now()->hour;
    $sapa = match (true) {
        $jam < 11 => 'Selamat pagi', $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore', default   => 'Selamat malam',
    };

    $links = [['Buat acara baru', route('events.create'), 'bg-blue-50 text-blue-600']];
    if ($berikutnya) {
        $links[] = ['Buka acara terdekat', route('events.show', $berikutnya), 'bg-rose-50 text-rose-500'];
        $links[] = ['Catat tamu datang', route('events.guests.create', $berikutnya), 'bg-amber-50 text-amber-500'];
        $links[] = ['Export data tamu', route('events.guests.export', $berikutnya), 'bg-emerald-50 text-emerald-500'];
    } else {
        $links[] = ['Lihat semua acara', '#daftar-acara', 'bg-rose-50 text-rose-500'];
    }

    $statCards = [
        ['Total Acara', $stats['acara'], 'calendar', 'bg-rose-50 text-rose-500'],
        ['Tamu Tercatat', $stats['tamu'], 'users', 'bg-blue-50 text-blue-500'],
        ['Orang Hadir', $stats['orang'], 'heart', 'bg-amber-50 text-amber-500'],
        ['Acara Mendatang', $stats['mendatang'], 'sparkles', 'bg-emerald-50 text-emerald-500'],
    ];

    $filters = ['' => 'Semua', 'mendatang' => 'Akan Datang', 'hari-ini' => 'Hari Ini', 'selesai' => 'Selesai'];
@endphp

<div class="flex items-center justify-between mb-12">
    <h1 class="text-2xl font-bold text-slate-800">Beranda</h1>
    <a href="{{ route('events.create') }}"
       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-lg shadow-blue-600/25 transition">
        <x-icon name="plus" class="w-4 h-4"/> Buat Acara
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
    {{-- Kartu sapaan --}}
    <div class="card lg:col-span-2 relative p-8 sm:p-10">
        <div class="relative z-10 sm:max-w-[55%]">
            <p class="text-sm text-slate-400 font-medium">{{ $sapa }} 👋</p>
            <h2 class="text-4xl font-bold text-slate-800 mt-1">Halo Manager</h2>
            <p class="text-slate-500 mt-3">Mau mengurus acara siapa hari ini?</p>

            @if ($berikutnya)
                <a href="{{ route('events.show', $berikutnya) }}"
                   class="inline-flex items-center gap-2 mt-5 text-xs font-semibold bg-rose-50 text-rose-600 px-3 py-1.5 rounded-full">
                    <x-icon name="calendar" class="w-3.5 h-3.5"/>
                    Terdekat: {{ $berikutnya->judul }} · {{ $berikutnya->tanggal->translatedFormat('d M') }}
                </a>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mt-7 text-sm">
                @foreach ($links as [$label, $url, $color])
                    <a href="{{ $url }}" class="group flex items-center gap-2.5 text-slate-600 hover:text-slate-900">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center {{ $color }} group-hover:translate-x-0.5 transition">
                            <x-icon name="chevron-right" class="w-3.5 h-3.5"/>
                        </span>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="hidden sm:block absolute -top-14 right-0 w-64 lg:w-72 pointer-events-none">
            @include('partials.ilustrasi')
        </div>
    </div>

    {{-- Tamu terbaru --}}
    <div>
        <h3 class="font-semibold text-slate-800 flex items-center gap-2 mb-4">
            <x-icon name="clock" class="w-5 h-5 text-slate-400"/> Tamu Terbaru
        </h3>
        <div class="space-y-3">
            @forelse ($tamuTerbaru as $g)
                <a href="{{ route('events.guests.index', $g->event) }}"
                   class="card p-4 flex items-center gap-3 hover:-translate-y-0.5 transition">
                    <span class="w-11 h-11 rounded-xl flex items-center justify-center text-white text-sm font-bold {{ $g->avatar }}">{{ $g->inisial }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-700 truncate">{{ $g->nama }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $g->event->judul }} · {{ $g->waktu_datang->diffForHumans() }}</p>
                    </div>
                    <x-icon name="chevron-right" class="w-4 h-4 text-slate-300"/>
                </a>
            @empty
                <div class="card p-6 text-center text-sm text-slate-400">Belum ada tamu tercatat.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-12">
    @foreach ($statCards as [$label, $value, $icon, $color])
        <div class="card p-6 hover:-translate-y-1 transition duration-300">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $color }}">
                <x-icon :name="$icon" class="w-6 h-6"/>
            </div>
            <p class="text-sm text-slate-400 mt-5">{{ $label }}</p>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($value, 0, ',', '.') }}</p>
        </div>
    @endforeach
</div>

{{-- Daftar acara --}}
<div id="daftar-acara" class="flex flex-wrap items-end justify-between gap-4 mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Semua Acara</h2>
        @if (request('q'))
            <p class="text-sm text-slate-400 mt-1">Hasil pencarian "{{ request('q') }}" · <a href="{{ route('events.index') }}" class="text-blue-600">reset</a></p>
        @endif
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach ($filters as $key => $label)
            <a href="{{ route('events.index', array_filter(['status' => $key, 'q' => request('q')])) }}#daftar-acara"
               class="px-4 py-2 rounded-xl text-sm font-medium bg-white transition
                      {{ request('status', '') === $key ? 'ring-2 ring-blue-500 text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

@if ($events->isEmpty())
    <div class="card text-center py-16 px-6">
        <div class="w-40 mx-auto">@include('partials.ilustrasi')</div>
        <p class="text-slate-500 mt-2 mb-5">{{ request()->hasAny(['q', 'status']) ? 'Acara tidak ditemukan.' : 'Belum ada acara. Yuk buat yang pertama!' }}</p>
        <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-semibold px-5 py-3 rounded-xl">
            <x-icon name="plus" class="w-4 h-4"/> Buat Acara
        </a>
    </div>
@else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($events as $event)
            <a href="{{ route('events.show', $event) }}" class="card group overflow-hidden hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                <div class="relative h-32 bg-gradient-to-br {{ $event->warna }} flex items-center justify-center overflow-hidden">
                    <span class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10"></span>
                    <span class="absolute -left-5 -bottom-10 w-24 h-24 rounded-full bg-white/10"></span>
                    <span class="text-3xl font-extrabold text-white tracking-wide group-hover:scale-110 transition duration-300">{{ $event->inisial }}</span>
                    <span class="absolute top-3 right-3 text-[11px] font-bold px-2.5 py-1 rounded-full bg-white/90 {{ $event->warna_status }}">{{ $event->status }}</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-slate-800 truncate">{{ $event->judul }}</h3>
                    <p class="text-sm text-slate-400 mt-2 flex items-center gap-1.5">
                        <x-icon name="calendar" class="w-4 h-4"/> {{ $event->tanggal->translatedFormat('l, d F Y') }}
                    </p>
                    @if ($event->lokasi)
                        <p class="text-sm text-slate-400 mt-1 flex items-center gap-1.5 truncate">
                            <x-icon name="map-pin" class="w-4 h-4"/> <span class="truncate">{{ $event->lokasi }}</span>
                        </p>
                    @endif
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-500">
                        <span class="flex items-center gap-1.5"><x-icon name="users" class="w-4 h-4"/><b class="text-slate-700">{{ $event->guests_count }}</b> tamu</span>
                        <span class="flex items-center gap-1.5"><x-icon name="heart" class="w-4 h-4"/><b class="text-slate-700">{{ $event->guests_sum_jumlah_orang ?? 0 }}</b> orang</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $events->links() }}</div>
@endif
@endsection