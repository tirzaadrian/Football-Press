@extends('layouts.admin')

@section('title', 'Dashboard - Football Press Admin')

@section('content')
<h1>Selamat Datang di Dashboard Admin</h1>
<p>Halo {{ auth()->user()->nama }}, selamat datang di sistem administrasi Football Press.</p>

<div class="stats">
    <div class="stat-card">
        <i class="bx bx-group"></i>
        <h4>Total Klub</h4>
        <p>{{ $stats['total_klub'] }}</p>
    </div>
    <div class="stat-card">
        <i class="bx bx-user"></i>
        <h4>Total Pemain</h4>
        <p>{{ $stats['total_pemain'] }}</p>
    </div>
    <div class="stat-card">
        <i class="bx bx-user-circle"></i>
        <h4>Total User</h4>
        <p>{{ $stats['total_user'] }}</p>
    </div>
    <div class="stat-card">
        <i class="bx bx-football"></i>
        <h4>Total Pertandingan</h4>
        <p>{{ $stats['total_pertandingan'] }}</p>
    </div>
</div>

<!-- Tombol Export PDF -->
<div style="margin-top: 30px; display: flex; gap: 15px; flex-wrap: wrap;">
    <button class="btn-tambah" onclick="window.location.href='{{ route('admin.klubs.export.pdf') }}'" style="display: flex; align-items: center; gap: 8px;">
        <i class="bx bx-download"></i> Export Data Klub (PDF)
    </button>
</div>
@endsection