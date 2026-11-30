@extends('layouts.app')
@section('title', 'Edit Tamu')

@section('content')
@include('events._header', ['tab' => 'tamu'])

<div class="max-w-3xl card p-8 sm:p-10">
    <div class="flex items-center gap-4 mb-8">
        <span class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-lg font-bold {{ $guest->avatar }}">{{ $guest->inisial }}</span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Data Tamu</h2>
            <p class="text-sm text-slate-400">Datang {{ $guest->waktu_datang->translatedFormat('d F Y, H:i') }}</p>
        </div>
    </div>

    <form action="{{ route('events.guests.update', [$event, $guest]) }}" method="POST">
        @csrf @method('PUT')
        @include('guests._form')
        <div class="mt-8 flex gap-3">
            <a href="{{ route('events.guests.index', $event) }}" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold rounded-xl py-3.5 transition">Batal</a>
            <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3.5 shadow-lg shadow-blue-600/25 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection