<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klub;
use App\Models\Pemain;
use App\Models\User;
use App\Models\Pertandingan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $stats = [
            'total_klub' => Klub::count(),
            'total_pemain' => Pemain::count(),
            'total_user' => User::where('role', 'user')->count(),
            'total_pertandingan' => Pertandingan::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}