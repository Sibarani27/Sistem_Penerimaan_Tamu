<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = ['mempelai_pria', 'mempelai_wanita', 'tanggal', 'lokasi', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function getJudulAttribute(): string
    {
        return "{$this->mempelai_pria} & {$this->mempelai_wanita}";
    }

    public function getInisialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->mempelai_pria, 0, 1)) . ' & ' . mb_strtoupper(mb_substr($this->mempelai_wanita, 0, 1));
    }

    public function getStatusAttribute(): string
    {
        if ($this->tanggal->isToday()) return 'Hari Ini';
        return $this->tanggal->isFuture() ? 'Akan Datang' : 'Selesai';
    }

    public function getWarnaStatusAttribute(): string
    {
        return match ($this->status) {
            'Hari Ini'    => 'text-emerald-600',
            'Akan Datang' => 'text-amber-600',
            default       => 'text-slate-500',
        };
    }

    // Warna gradien kartu acara (bergantian berdasarkan id)
    public function getWarnaAttribute(): string
    {
        $warna = [
            'from-rose-400 to-pink-500', 'from-blue-500 to-indigo-500', 'from-amber-400 to-orange-500',
            'from-emerald-400 to-teal-500', 'from-violet-500 to-purple-500', 'from-sky-400 to-cyan-500',
        ];
        return $warna[$this->id % count($warna)];
    }
}