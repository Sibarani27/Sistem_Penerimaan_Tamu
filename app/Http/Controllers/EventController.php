<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->withCount('guests')
            ->withSum('guests', 'jumlah_orang')
            ->when($request->q, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('mempelai_pria', 'like', "%{$s}%")
                                       ->orWhere('mempelai_wanita', 'like', "%{$s}%")
                                       ->orWhere('lokasi', 'like', "%{$s}%")))
            ->when($request->status === 'mendatang', fn ($q) => $q->whereDate('tanggal', '>', today()))
            ->when($request->status === 'hari-ini', fn ($q) => $q->whereDate('tanggal', today()))
            ->when($request->status === 'selesai', fn ($q) => $q->whereDate('tanggal', '<', today()))
            ->orderByDesc('tanggal')
            ->paginate(9)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'stats'  => [
                'acara'     => Event::count(),
                'tamu'      => Guest::count(),
                'orang'     => (int) Guest::sum('jumlah_orang'),
                'mendatang' => Event::whereDate('tanggal', '>=', today())->count(),
            ],
            'berikutnya'  => Event::whereDate('tanggal', '>=', today())->orderBy('tanggal')->first(),
            'tamuTerbaru' => Guest::with('event')->latest('waktu_datang')->take(4)->get(),
        ]);
    }

    public function create()
    {
        return view('events.create', ['event' => new Event()]);
    }

    public function store(Request $request)
    {
        $event = Event::create($this->validated($request));

        return redirect()->route('events.show', $event)
            ->with('success', "Acara {$event->judul} berhasil dibuat 🎉");
    }

    public function show(Event $event)
    {
        return view('events.show', [
            'event'       => $event,
            'totalTamu'   => $event->guests()->count(),
            'totalOrang'  => (int) $event->guests()->sum('jumlah_orang'),
            'amplop'      => $event->guests()->where('hadiah', 'Amplop')->count(),
            'kado'        => $event->guests()->where('hadiah', 'Kado')->count(),
            'perKategori' => $event->guests()->selectRaw('kategori, COUNT(*) as total')
                                ->groupBy('kategori')->pluck('total', 'kategori'),
            'terbaru'     => $event->guests()->latest('waktu_datang')->take(5)->get(),
            'ucapanTerbaru' => $event->guests()->whereNotNull('ucapan')->where('ucapan', '!=', '')
                                ->latest('waktu_datang')->take(3)->get(),
        ]);
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validated($request));

        return redirect()->route('events.show', $event)->with('success', 'Data acara diperbarui.');
    }

    public function destroy(Event $event)
    {
        $judul = $event->judul;
        $event->delete();

        return redirect()->route('events.index')->with('success', "Acara {$judul} telah dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'mempelai_pria'   => ['required', 'string', 'max:100'],
            'mempelai_wanita' => ['required', 'string', 'max:100'],
            'tanggal'         => ['required', 'date'],
            'lokasi'          => ['nullable', 'string', 'max:255'],
            'keterangan'      => ['nullable', 'string', 'max:1000'],
        ]);
    }
}