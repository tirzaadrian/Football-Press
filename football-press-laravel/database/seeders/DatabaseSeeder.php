<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Klub;
use App\Models\Pemain;
use App\Models\Pertandingan;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        Pertandingan::query()->delete();
        Pemain::query()->delete();
        Klub::query()->delete();
        User::where('email', '!=', 'admin@footballpress.com')->delete();

        // Create Admin User
        User::create([
            'name' => 'Admin Football Press',
            'username' => 'admin',
            'email' => 'admin@footballpress.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'nama' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Create Klubs
        $barcelona = Klub::create([
            'nama_klub' => 'FC Barcelona',
            'negara' => 'Spanyol',
            'liga' => 'La Liga',
            'logo' => 'barcelona.png',
        ]);

        $realMadrid = Klub::create([
            'nama_klub' => 'Real Madrid',
            'negara' => 'Spanyol',
            'liga' => 'La Liga',
            'logo' => 'realmadrid.png',
        ]);

        $atletico = Klub::create([
            'nama_klub' => 'Atletico Madrid',
            'negara' => 'Spanyol',
            'liga' => 'La Liga',
            'logo' => 'atletico.png',
        ]);

        $realOviedo = Klub::create([
            'nama_klub' => 'Real Oviedo',
            'negara' => 'Spanyol',
            'liga' => 'La Liga',
            'logo' => 'real_oviedo.png',
        ]);

        // Create Pemains
        Pemain::create([
            'nama_pemain' => 'Kylian Mbappé',
            'klub_id' => $realMadrid->id,
            'posisi' => 'Striker',
            'usia' => 25,
            'foto' => 'mbappe.png',
            'gol' => 15,
        ]);

        Pemain::create([
            'nama_pemain' => 'Julian Alvarez',
            'klub_id' => $barcelona->id,
            'posisi' => 'Striker',
            'usia' => 24,
            'foto' => 'alvarez.png',
            'gol' => 12,
        ]);

        Pemain::create([
            'nama_pemain' => 'Etta Eyong',
            'klub_id' => $atletico->id,
            'posisi' => 'Midfielder',
            'usia' => 23,
            'foto' => 'eyong.png',
            'gol' => 8,
        ]);

        // Create Pertandingan
        Pertandingan::create([
            'klub_home_id' => $realOviedo->id,
            'klub_away_id' => $barcelona->id,
            'skor_home' => 1,
            'skor_away' => 3,
            'tanggal' => now()->subDays(2),
            'liga' => 'La Liga',
            'highlight' => 'Sekian lama tak cetak gol kini kembali bersinari',
        ]);

        Pertandingan::create([
            'klub_home_id' => $atletico->id,
            'klub_away_id' => $realMadrid->id,
            'skor_home' => 5,
            'skor_away' => 2,
            'tanggal' => now()->subDays(1),
            'liga' => 'La Liga',
            'highlight' => 'Super Big match mempertemukan klub besari',
        ]);

        $this->command->info('Sample data for Football Press created successfully!');
        $this->command->info('Admin Login: username=admin, password=password123');
        $this->command->info('User Login: username=johndoe, password=password123');
    }
}