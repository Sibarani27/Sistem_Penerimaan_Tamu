<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function index(Request $request, Event $event)
    {
        $guests = $event->guests()
            ->when($request->q, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")
                                       ->orWhere('alamat', 'like', "%{$s}%")))
            ->when($request->kategori, fn ($q, $kat) => $q->where('kategori', $kat))
            ->latest('waktu_datang')
            ->paginate(15)
            ->withQueryString();

        return view('guests.index', compact('event', 'guests'));
    }

    public function create(Event $event)
{
    return view('guests.create', [
        'event'   => $event,
        'guest'   => new Guest(),
        'terbaru' => $event->guests()->latest('waktu_datang')->take(6)->get(),
    ]);
}

    public function store(Request $request, Event $event)
    {
        $data = $this->validated($request);
        $data['waktu_datang'] = now();

        $guest = $event->guests()->create($data);

        return redirect()->route('events.guests.create', $event)
            ->with('success', "Terima kasih, {$guest->nama} sudah tercatat 🎉");
    }

    public function edit(Event $event, Guest $guest)
    {
        return view('guests.edit', compact('event', 'guest'));
    }

    public function update(Request $request, Event $event, Guest $guest)
    {
        $guest->update($this->validated($request));

        return redirect()->route('events.guests.index', $event)
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Event $event, Guest $guest)
    {
        $guest->delete();

        return back()->with('success', 'Data tamu dihapus.');
    }

    public function export(Event $event)
    {
        $filename = 'tamu-' . Str::slug($event->judul) . '-' . $event->tanggal->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($event) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ["Buku Tamu Pernikahan {$event->judul}"], ';');
            fputcsv($out, [$event->tanggal->translatedFormat('l, d F Y') . ($event->lokasi ? " - {$event->lokasi}" : '')], ';');
            fputcsv($out, [], ';');
            fputcsv($out, ['No', 'Nama', 'Alamat', 'No HP', 'Kategori',
                           'Jumlah Orang', 'Hadiah', 'Ucapan', 'Waktu Datang'], ';');

            $no = 1;
            $event->guests()->orderBy('waktu_datang')->chunk(200, function ($guests) use ($out, &$no) {
                foreach ($guests as $g) {
                    fputcsv($out, [
                        $no++, $g->nama, $g->alamat, $g->no_hp, $g->kategori,
                        $g->jumlah_orang, $g->hadiah, $g->ucapan,
                        $g->waktu_datang->format('d/m/Y H:i'),
                    ], ';');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'alamat'       => ['nullable', 'string', 'max:255'],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'kategori'     => ['required', Rule::in(Guest::KATEGORI)],
            'jumlah_orang' => ['required', 'integer', 'min:1', 'max:50'],
            'hadiah'       => ['required', Rule::in(Guest::HADIAH)],
            'ucapan'       => ['nullable', 'string', 'max:1000'],
        ]);
    }
}