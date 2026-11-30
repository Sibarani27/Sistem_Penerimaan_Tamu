@extends('layouts.app')
@section('title', $event->judul)

@section('content')
@include('events._header', ['tab' => 'ringkasan'])

@php
    $statCards = [
        ['Tamu Tercatat', $totalTamu, 'users', 'bg-blue-50 text-blue-500'],
        ['Orang Hadir', $totalOrang, 'heart', 'bg-rose-50 text-rose-500'],
        ['Amplop', $amplop, 'mail', 'bg-amber-50 text-amber-500'],
        ['Kado', $kado, 'gift', 'bg-emerald-50 text-emerald-500'],
    ];
    $warnaBar = ['Keluarga' => 'bg-rose-400', 'Teman' => 'bg-blue-400', 'Rekan Kerja' => 'bg-amber-400', 'Tetangga' => 'bg-emerald-400', 'Lainnya' => 'bg-slate-400'];
@endphp

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    @foreach ($statCards as [$label, $value, $icon, $color])
        <div class="card p-6 hover:-translate-y-1 transition duration-300">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $color }}"><x-icon :name="$icon" class="w-6 h-6"/></div>
            <p class="text-sm text-slate-400 mt-5">{{ $label }}</p>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($value, 0, ',', '.') }}</p>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Tamu terbaru --}}
    <div class="lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-800">Tamu Terbaru</h2>
            <a href="{{ route('events.guests.index', $event) }}" class="text-sm font-medium text-slate-400 hover:text-blue-600">Lihat Semua</a>
        </div>

        <div class="space-y-3">
            @forelse ($terbaru as $g)
                <div class="card p-4 flex items-center gap-4 hover:-translate-y-0.5 transition">
                    <span class="w-12 h-12 rounded-2xl flex items-center justify-center text-white font-bold {{ $g->avatar }}">{{ $g->inisial }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-800 truncate">{{ $g->nama }}</p>
                        <span class="inline-block mt-1 text-xs font-medium px-2.5 py-1 rounded-lg {{ $g->warna_kategori }}">
                            {{ \App\Models\Guest::IKON_KATEGORI[$g->kategori] ?? '' }} {{ $g->kategori }}
                        </span>
                    </div>
                    <div class="hidden sm:block text-center px-4">
                        <p class="font-bold text-slate-700">{{ $g->jumlah_orang }}</p>
                        <p class="text-xs text-slate-400">orang</p>
                    </div>
                    <div class="text-right text-xs text-slate-400 w-16">
                        <p class="font-semibold text-slate-600">{{ $g->waktu_datang->format('H:i') }}</p>
                        <p class="mt-0.5">{{ $g->hadiah !== 'Tidak Ada' ? \App\Models\Guest::IKON_HADIAH[$g->hadiah] . ' ' . $g->hadiah : '' }}</p>
                    </div>
                </div>
            @empty
                <div class="card p-10 text-center">
                    <p class="text-slate-400 mb-4">Belum ada tamu yang tercatat.</p>
                    <a href="{{ route('events.guests.create', $event) }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl">
                        <x-icon name="plus" class="w-4 h-4"/> Catat Tamu Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        {{-- Per kategori --}}
        <div class="card p-6">
            <h2 class="font-bold text-slate-800 mb-5">Per Kategori</h2>
            @foreach (\App\Models\Guest::KATEGORI as $kat)
                @php $jumlah = $perKategori[$kat] ?? 0; @endphp
                <div class="mb-4 last:mb-0">
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-slate-600">{{ \App\Models\Guest::IKON_KATEGORI[$kat] }} {{ $kat }}</span>
                        <span class="font-semibold text-slate-800">{{ $jumlah }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $warnaBar[$kat] }}" style="width: {{ $totalTamu ? ($jumlah / $totalTamu * 100) : 0 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Ucapan --}}
        <div class="card p-6">
            <h2 class="font-bold text-slate-800 mb-4 flex items-center gap-2"><x-icon name="message" class="w-5 h-5 text-rose-400"/> Ucapan & Doa</h2>
            @forelse ($ucapanTerbaru as $u)
                <div class="mb-4 last:mb-0 bg-rose-50/60 rounded-xl p-4">
                    <p class="text-sm text-slate-600 italic">"{{ \Illuminate\Support\Str::limit($u->ucapan, 120) }}"</p>
                    <p class="text-xs font-semibold text-rose-500 mt-2">— {{ $u->nama }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada ucapan.</p>
            @endforelse
        </div>

        @if ($event->keterangan)
            <div class="card p-6">
                <h2 class="font-bold text-slate-800 mb-2">Keterangan</h2>
                <p class="text-sm text-slate-500 whitespace-pre-line">{{ $event->keterangan }}</p>
            </div>
        @endif
    </div>
</div>
@endsection