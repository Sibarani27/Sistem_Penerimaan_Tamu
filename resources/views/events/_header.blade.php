@php
    $tabs = [
        'ringkasan' => ['Ringkasan', 'chart', route('events.show', $event)],
        'tamu'      => ['Daftar Tamu', 'users', route('events.guests.index', $event)],
        'tambah'    => ['Tamu Datang', 'user-plus', route('events.guests.create', $event)],
    ];
@endphp

<a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-blue-600 mb-5">
    <x-icon name="arrow-left" class="w-4 h-4"/> Semua Acara
</a>

<div class="relative rounded-3xl bg-gradient-to-br from-[#36457a] via-[#3f5b8f] to-[#4b84a8] text-white p-8 sm:p-10 mb-6 shadow-xl shadow-slate-500/20">
    {{-- dekorasi --}}
    <div class="absolute inset-0 rounded-3xl overflow-hidden pointer-events-none">
        <span class="absolute -right-10 -bottom-20 w-72 h-72 rounded-full bg-white/5"></span>
        <span class="absolute right-40 -top-16 w-40 h-40 rounded-full bg-white/5"></span>
        <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 800 260" preserveAspectRatio="none" fill="none" stroke="white">
            <path d="M0 200 C150 140 300 260 500 170 S750 120 800 150"/>
            <path d="M0 225 C170 165 320 285 520 195 S760 145 800 175"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-lg">
        <p class="text-xs font-semibold tracking-[.2em] text-white/60 uppercase">Pernikahan · {{ $event->status }}</p>
        <h1 class="text-3xl sm:text-4xl font-bold mt-2 leading-tight">{{ $event->judul }}</h1>
        <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 text-sm text-white/75">
            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="w-4 h-4"/>{{ $event->tanggal->translatedFormat('l, d F Y') }}</span>
            @if ($event->lokasi)
                <span class="flex items-center gap-1.5"><x-icon name="map-pin" class="w-4 h-4"/>{{ $event->lokasi }}</span>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3 mt-7">
            <a href="{{ route('events.guests.create', $event) }}"
               class="inline-flex items-center gap-3 bg-white text-slate-800 font-semibold pl-5 pr-2 py-2 rounded-2xl hover:shadow-lg hover:-translate-y-0.5 transition">
                Catat Tamu
                <span class="w-8 h-8 rounded-full bg-[#3f5b8f] text-white flex items-center justify-center"><x-icon name="plus" class="w-4 h-4"/></span>
            </a>
            <a href="{{ route('events.guests.export', $event) }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-sm font-medium transition">
                <x-icon name="download" class="w-4 h-4"/> Export
            </a>
            <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-sm font-medium transition">
                <x-icon name="edit" class="w-4 h-4"/> Edit
            </a>
        </div>
    </div>

    <div class="hidden md:block absolute right-6 lg:right-14 -top-14 w-60 lg:w-72 pointer-events-none">
        @include('partials.ilustrasi')
    </div>
</div>

<div class="flex flex-wrap gap-3 mb-8">
    @foreach ($tabs as $key => [$label, $icon, $url])
        @php $aktif = ($tab ?? '') === $key; @endphp
        <a href="{{ $url }}"
           class="inline-flex items-center gap-2.5 bg-white pl-2 pr-4 py-2 rounded-xl text-sm font-medium transition
                  {{ $aktif ? 'ring-2 ring-blue-500 text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-800 hover:shadow-sm' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $aktif ? 'bg-blue-50' : 'bg-slate-50' }}">
                <x-icon :name="$icon" class="w-4 h-4"/>
            </span>
            {{ $label }}
        </a>
    @endforeach
</div>