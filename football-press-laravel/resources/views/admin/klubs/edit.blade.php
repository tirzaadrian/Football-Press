@extends('layouts.admin')

@section('title', 'Edit Klub - Football Press Admin')

@section('content')
<h3>Edit Klub</h3>

<div class="form-login">
    <form action="{{ route('admin.klubs.update', $klub) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <label for="nama_klub">Nama Klub</label>
        <input class="input" type="text" name="nama_klub" id="nama_klub" placeholder="Nama Klub" value="{{ old('nama_klub', $klub->nama_klub) }}" required>
        @error('nama_klub')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="negara">Negara</label>
        <input class="input" type="text" name="negara" id="negara" placeholder="Negara" value="{{ old('negara', $klub->negara) }}" required>
        @error('negara')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="liga">Liga</label>
        <input class="input" type="text" name="liga" id="liga" placeholder="Liga" value="{{ old('liga', $klub->liga) }}" required>
        @error('liga')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <label for="logo">Logo Klub</label>
        <div style="margin-bottom: 10px;">
            <img src="{{ asset('CLUB/' . $klub->logo) }}" width="100" style="border: 1px solid #ddd; padding: 5px;">
        </div>
        <input type="file" name="logo" id="logo" accept="image/*">
        <small>Kosongkan jika tidak ingin mengganti logo</small>
        @error('logo')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror

        <button type="submit" class="btn-simpan" name="edit">Update</button>
        <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='{{ route('admin.klubs.index') }}'">Batal</button>
    </form>
</div>
@endsection