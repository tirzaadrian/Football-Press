<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    use HasFactory;

    protected $fillable = [
        'klub_home_id',
        'klub_away_id',
        'skor_home',
        'skor_away',
        'tanggal',
        'liga',
        'highlight',
    ];

    public function klubHome()
    {
        return $this->belongsTo(Klub::class, 'klub_home_id');
    }

    public function klubAway()
    {
        return $this->belongsTo(Klub::class, 'klub_away_id');
    }

    // Method untuk mendapatkan pemenang
    public function pemenang()
    {
        if ($this->skor_home > $this->skor_away) {
            return $this->klubHome;
        } elseif ($this->skor_away > $this->skor_home) {
            return $this->klubAway;
        }
        
        return null; // Seri
    }
}