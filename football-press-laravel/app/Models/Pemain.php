<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pemain',
        'klub_id',
        'posisi',
        'usia',
        'foto',
        'gol',
    ];

    public function klub()
    {
        return $this->belongsTo(Klub::class);
    }
}