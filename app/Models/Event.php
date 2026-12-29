<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';
    protected $primaryKey = 'id_event';
    protected $guarded = [];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function cabangLomba()
    {
        return $this->hasMany(CabangLomba::class, 'id_event', 'id_event');
    }

    public function cabangLombas()
    {
        return $this->hasMany(CabangLomba::class, 'id_event', 'id_event');
    }

    public function panitia()
    {
        return $this->hasMany(Panitia::class, 'id_event', 'id_event');
    }

    public function penyelenggara()
    {
        return $this->belongsTo(Panitia::class, 'id_panitia', 'id_panitia');
    }
    public function getPosterUrlAttribute(): string
    {
        $rawPoster = trim((string) ($this->poster ?? $this->banner ?? $this->gambar ?? ''));
        $cleanPoster = ltrim(str_replace('\\', '/', $rawPoster), '/');

        if (str_starts_with($cleanPoster, 'public/')) {
            $cleanPoster = substr($cleanPoster, 7);
        }

        if ($cleanPoster === '') {
            return asset('images/pnl.png');
        }

        if (str_starts_with($cleanPoster, 'http://') || str_starts_with($cleanPoster, 'https://')) {
            return $cleanPoster;
        }

        if (str_starts_with($cleanPoster, 'storage/')) {
            return asset($cleanPoster);
        }

        return asset('storage/' . $cleanPoster);
    }
}