@extends('layouts.app')
@section('title', 'Buat Acara')

@section('content')
<a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-600 mb-5">
    <x-icon name="arrow-left" class="w-4 h-4"/> Kembali
</a>

<div class="grid lg:grid-cols-5 gap-6">
    <div class="hidden lg:flex lg:col-span-2 relative rounded-3xl bg-gradient-to-br from-[#36457a] via-[#3f5b8f] to-[#4b84a8] text-white p-10 flex-col justify-between overflow-hidden">
        <span class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-white/5"></span>
        <div>
            <p class="text-xs font-semibold tracking-[.2em] text-white/60 uppercase">Acara Baru</p>
            <h2 class="text-3xl font-bold mt-2 leading-tight">Satu langkah lagi menuju hari bahagia ✨</h2>
            <p class="text-white/70 text-sm mt-3">Isi data pernikahan, lalu mulai catat setiap tamu yang datang.</p>
        </div>
        <div class="w-64 mx-auto">@include('partials.ilustrasi')</div>
    </div>

    <div class="lg:col-span-3 card p-8 sm:p-10">
        <h1 class="text-2xl font-bold text-slate-800">Buat Acara Baru</h1>
        <p class="text-slate-400 text-sm mt-1 mb-8">Data ini bisa diubah kapan saja.</p>

        <form action="{{ route('events.store') }}" method="POST">
            @csrf
            @include('events._form')
            <button class="mt-8 w-full inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3.5 shadow-lg shadow-blue-600/25 transition">
                <x-icon name="check" class="w-5 h-5"/> Buat Acara
            </button>
        </form>
    </div>
</div>
@endsection