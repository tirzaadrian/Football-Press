<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Klub extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_klub',
        'negara',
        'liga',
        'logo',
    ];

    public function pemains()
    {
        return $this->hasMany(Pemain::class);
    }

    public function pertandinganHome()
    {
        return $this->hasMany(Pertandingan::class, 'klub_home_id');
    }

    public function pertandinganAway()
    {
        return $this->hasMany(Pertandingan::class, 'klub_away_id');
    }

    // Method untuk mendapatkan semua pertandingan klub
    public function semuaPertandingan()
    {
        return Pertandingan::where('klub_home_id', $this->id)
                          ->orWhere('klub_away_id', $this->id)
                          ->get();
    }
}