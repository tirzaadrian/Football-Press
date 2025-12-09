@extends('layouts.admin')

@section('title', 'Detail Klub - Football Press Admin')

@section('content')
<h3>Detail Klub</h3>

<div class="form-login">
    <div style="text-align: center; margin: 20px 0;">
        <img src="{{ asset('CLUB/' . $klub->logo) }}" width="150" style="border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
        <h4>{{ $klub->nama_klub }}</h4>
        <p><strong>Negara:</strong> {{ $klub->negara }}</p>
        <p><strong>Liga:</strong> {{ $klub->liga }}</p>
        <p><strong>Dibuat:</strong> {{ $klub->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div style="display: flex; gap: 10px; justify-content: center; margin-top: 30px;">
        <a href="{{ route('admin.klubs.edit', $klub) }}" class="btn-simpan" style="text-decoration: none; text-align: center;">Edit</a>
        <form action="{{ route('admin.klubs.destroy', $klub) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-simpan" style="background: #dc3545;" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
        </form>
        <a href="{{ route('admin.klubs.index') }}" class="btn-simpan" style="background: #6c757d; text-decoration: none; text-align: center;">Kembali</a>
    </div>
</div>
@endsection