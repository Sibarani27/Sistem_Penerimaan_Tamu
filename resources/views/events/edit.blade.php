@extends('layouts.app')
@section('title', 'Edit Acara')

@section('content')
<a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-600 mb-5">
    <x-icon name="arrow-left" class="w-4 h-4"/> Kembali ke acara
</a>

<div class="max-w-3xl space-y-6">
    <div class="card p-8 sm:p-10">
        <h1 class="text-2xl font-bold text-slate-800 mb-8">Edit Acara</h1>
        <form action="{{ route('events.update', $event) }}" method="POST">
            @csrf @method('PUT')
            @include('events._form')
            <button class="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3.5 shadow-lg shadow-blue-600/25 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-4 ring-1 ring-rose-100">
        <span class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center"><x-icon name="trash" class="w-6 h-6"/></span>
        <div class="flex-1">
            <h2 class="font-bold text-slate-800">Hapus Acara</h2>
            <p class="text-sm text-slate-400">Semua data tamu ikut terhapus permanen. Export datanya terlebih dahulu.</p>
        </div>
        <form action="{{ route('events.destroy', $event) }}" method="POST"
              onsubmit="return confirm('Yakin hapus acara {{ addslashes($event->judul) }} beserta SEMUA tamunya?')">
            @csrf @method('DELETE')
            <button class="bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold px-5 py-3 rounded-xl transition">Hapus</button>
        </form>
    </div>
</div>
@endsection