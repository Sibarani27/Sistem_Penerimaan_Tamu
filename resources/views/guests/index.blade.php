@extends('layouts.app')
@section('title', 'Tamu ' . $event->judul)

@section('content')
@include('events._header', ['tab' => 'tamu'])

<div class="card p-4 sm:p-5 mb-6 flex flex-col lg:flex-row lg:items-center gap-4">
    <form method="GET" class="flex-1">
        @if (request('kategori')) <input type="hidden" name="kategori" value="{{ request('kategori') }}"> @endif
        <label class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-2.5">
            <x-icon name="search" class="w-4 h-4 text-slate-400"/>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau alamat tamu..." class="flex-1 bg-transparent outline-none text-sm">
        </label>
    </form>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('events.guests.index', array_filter(['event' => $event->id, 'q' => request('q')])) }}"
           class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ !request('kategori') ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }}">Semua</a>
        @foreach (\App\Models\Guest::KATEGORI as $kat)
            <a href="{{ route('events.guests.index', array_filter(['event' => $event->id, 'kategori' => $kat, 'q' => request('q')])) }}"
               class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request('kategori') === $kat ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }}">
                {{ \App\Models\Guest::IKON_KATEGORI[$kat] }} {{ $kat }}
            </a>
        @endforeach
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4 font-semibold">Tamu</th>
                    <th class="px-4 py-4 font-semibold">Kategori</th>
                    <th class="px-4 py-4 font-semibold text-center">Orang</th>
                    <th class="px-4 py-4 font-semibold">Hadiah</th>
                    <th class="px-4 py-4 font-semibold">Datang</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guests as $g)
                    <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50/60 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold {{ $g->avatar }}">{{ $g->inisial }}</span>
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800">{{ $g->nama }}</p>
                                    <p class="text-xs text-slate-400 truncate max-w-[220px]">
                                        {{ $g->alamat ?: ($g->ucapan ? '"' . \Illuminate\Support\Str::limit($g->ucapan, 40) . '"' : '-') }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-lg whitespace-nowrap {{ $g->warna_kategori }}">{{ $g->kategori }}</span>
                        </td>
                        <td class="px-4 py-4 text-center font-semibold text-slate-700">{{ $g->jumlah_orang }}</td>
                        <td class="px-4 py-4 text-slate-500 whitespace-nowrap">{{ \App\Models\Guest::IKON_HADIAH[$g->hadiah] ?? '' }} {{ $g->hadiah !== 'Tidak Ada' ? $g->hadiah : '' }}</td>
                        <td class="px-4 py-4 text-slate-400 whitespace-nowrap">{{ $g->waktu_datang->format('d/m · H:i') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('events.guests.edit', [$event, $g]) }}" title="Edit"
                                   class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition">
                                    <x-icon name="edit" class="w-4 h-4"/>
                                </a>
                                <form action="{{ route('events.guests.destroy', [$event, $g]) }}" method="POST"
                                      onsubmit="return confirm('Hapus data {{ addslashes($g->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button title="Hapus" class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-100 flex items-center justify-center transition">
                                        <x-icon name="trash" class="w-4 h-4"/>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-16">
                            <p class="text-slate-400 mb-4">Belum ada data tamu.</p>
                            <a href="{{ route('events.guests.create', $event) }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl">
                                <x-icon name="plus" class="w-4 h-4"/> Catat Tamu
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $guests->links() }}</div>
@endsection