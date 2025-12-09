<?php

namespace App\Http\Controllers;

use App\Models\Klub;
use App\Models\Pertandingan;
use App\Models\Pemain;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $pertandingan = Pertandingan::with(['klubHome', 'klubAway'])
            ->latest()
            ->take(5)
            ->get();

        $klasemen = $this->hitungKlasemen();
        $topScorer = Pemain::with('klub')->orderBy('gol', 'desc')->take(3)->get();

        return view('index', compact('pertandingan', 'klasemen', 'topScorer'));
    }

    public function dashboard()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $pertandingan = Pertandingan::with(['klubHome', 'klubAway'])
            ->latest()
            ->take(5)
            ->get();

        $klasemen = $this->hitungKlasemen();
        $topScorer = Pemain::with('klub')->orderBy('gol', 'desc')->take(3)->get();

        return view('dashboard', compact('pertandingan', 'klasemen', 'topScorer'));
    }

    private function hitungKlasemen()
    {
        $klubs = Klub::all();
        $klasemen = [];

        foreach ($klubs as $klub) {
            $main = Pertandingan::where(function($query) use ($klub) {
                $query->where('klub_home_id', $klub->id)
                      ->orWhere('klub_away_id', $klub->id);
            })->count();

            $menang = Pertandingan::where(function($query) use ($klub) {
                $query->where('klub_home_id', $klub->id)->where('skor_home', '>', 'skor_away')
                      ->orWhere('klub_away_id', $klub->id)->where('skor_away', '>', 'skor_home');
            })->count();

            $kalah = Pertandingan::where(function($query) use ($klub) {
                $query->where('klub_home_id', $klub->id)->where('skor_home', '<', 'skor_away')
                      ->orWhere('klub_away_id', $klub->id)->where('skor_away', '<', 'skor_home');
            })->count();

            $seri = $main - $menang - $kalah;
            $poin = ($menang * 3) + $seri;

            $klasemen[] = [
                'klub' => $klub,
                'main' => $main,
                'menang' => $menang,
                'seri' => $seri,
                'kalah' => $kalah,
                'poin' => $poin
            ];
        }

        usort($klasemen, function($a, $b) {
            return $b['poin'] - $a['poin'];
        });

        return $klasemen;
    }
}