@extends('layouts.admin')

@section('title', 'Tambah Klub - Football Press Admin')

@section('content')
<h3>Tambah Klub</h3>

<div class="form-login">
    <form action="{{ route('admin.klubs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label for="nama_klub">Nama Klub</label>
        <input class="input" type="text" name="nama_klub" id="nama_klub" placeholder="Nama Klub" required>
        @error('nama_klub')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="negara">Negara</label>
        <input class="input" type="text" name="negara" id="negara" placeholder="Negara" required>
        @error('negara')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="liga">Liga</label>
        <input class="input" type="text" name="liga" id="liga" placeholder="Liga" required>
        @error('liga')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="logo">Logo Klub</label>
        <input type="file" name="logo" id="logo" accept="image/*" required>
        <small>Format: JPG, JPEG, PNG | Max: 2MB</small>
        @error('logo')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <button type="submit" class="btn-simpan" name="simpan">Simpan</button>
        <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='{{ route('admin.klubs.index') }}'">Batal</button>
    </form>
</div>
@endsection