@extends('layouts.app')
@section('title', 'Tamu Datang — ' . $event->judul)

@section('content')
@include('events._header', ['tab' => 'tambah'])

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card p-8 sm:p-10">
        <h2 class="text-2xl font-bold text-slate-800">Tamu Datang</h2>
        <p class="text-slate-400 text-sm mt-1 mb-8">Setelah disimpan, form otomatis kosong untuk tamu berikutnya.</p>

        <form action="{{ route('events.guests.store', $event) }}" method="POST">
            @csrf
            @include('guests._form')
            <button class="mt-8 w-full inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-4 text-lg shadow-lg shadow-blue-600/25 transition">
                <x-icon name="check" class="w-5 h-5"/> Simpan
            </button>
        </form>
    </div>

    <div>
        <h3 class="font-semibold text-slate-800 flex items-center gap-2 mb-4">
            <x-icon name="clock" class="w-5 h-5 text-slate-400"/> Baru Saja Datang
        </h3>
        <div class="space-y-3">
            @forelse ($terbaru as $g)
                <div class="card p-4 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold {{ $g->avatar }}">{{ $g->inisial }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-700 truncate">{{ $g->nama }}</p>
                        <p class="text-xs text-slate-400">{{ $g->kategori }} · {{ $g->jumlah_orang }} orang</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $g->waktu_datang->format('H:i') }}</span>
                </div>
            @empty
                <div class="card p-6 text-center text-sm text-slate-400">Belum ada tamu. Tamu pertama akan muncul di sini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection