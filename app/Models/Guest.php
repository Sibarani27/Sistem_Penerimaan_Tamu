<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    public const KATEGORI = ['Keluarga', 'Teman', 'Rekan Kerja', 'Tetangga', 'Lainnya'];
    public const HADIAH   = ['Amplop', 'Kado', 'Tidak Ada'];

    public const IKON_KATEGORI = [
        'Keluarga' => '🏠', 'Teman' => '🤝', 'Rekan Kerja' => '💼', 'Tetangga' => '🏡', 'Lainnya' => '✨',
    ];
    public const IKON_HADIAH = ['Amplop' => '✉️', 'Kado' => '🎁', 'Tidak Ada' => '—'];

    public const WARNA_KATEGORI = [
        'Keluarga'    => 'bg-rose-50 text-rose-600',
        'Teman'       => 'bg-blue-50 text-blue-600',
        'Rekan Kerja' => 'bg-amber-50 text-amber-600',
        'Tetangga'    => 'bg-emerald-50 text-emerald-600',
        'Lainnya'     => 'bg-slate-100 text-slate-600',
    ];

    protected $fillable = [
        'nama', 'alamat', 'no_hp', 'kategori',
        'jumlah_orang', 'hadiah', 'ucapan', 'waktu_datang',
    ];

    protected $casts = ['waktu_datang' => 'datetime'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getWarnaKategoriAttribute(): string
    {
        return self::WARNA_KATEGORI[$this->kategori] ?? self::WARNA_KATEGORI['Lainnya'];
    }

    // "Budi Santoso" -> "BS"
    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama));
        return mb_strtoupper(mb_substr($kata[0], 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : ''));
    }

    // Warna avatar konsisten untuk nama yang sama
    public function getAvatarAttribute(): string
    {
        $warna = [
            'from-rose-400 to-pink-500', 'from-blue-400 to-indigo-500', 'from-amber-400 to-orange-500',
            'from-emerald-400 to-teal-500', 'from-violet-400 to-purple-500',
        ];
        return 'bg-gradient-to-br ' . $warna[crc32($this->nama) % count($warna)];
    }
}