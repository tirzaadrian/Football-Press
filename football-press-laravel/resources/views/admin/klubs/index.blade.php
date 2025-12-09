@extends('layouts.admin')

@section('title', 'Data Klub - Football Press Admin')

@section('content')
<h3>Data Klub</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<button class="btn-tambah" onclick="window.location.href='{{ route('admin.klubs.create') }}'">
    + Tambah Klub
</button>

<button class="btn-tambah" onclick="window.location.href='{{ route('admin.klubs.export.pdf') }}'" style="background: #28a745; margin-left: 10px;">
    <i class='bx bx-download'></i> Export PDF
</button>

<table class="table-data">
    <thead>
        <tr>
            <th>Logo</th>
            <th>Nama Klub</th>
            <th>Negara</th>
            <th>Liga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($klubs as $klub)
        <tr>
            <td>
                <img src="{{ asset('CLUB/' . $klub->logo) }}" width="60" alt="{{ $klub->nama_klub }}">
            </td>
            <td>{{ $klub->nama_klub }}</td>
            <td>{{ $klub->negara }}</td>
            <td>{{ $klub->liga }}</td>
            <td>
                <a href="{{ route('admin.klubs.show', $klub) }}" class="edit">Lihat</a>
                <a href="{{ route('admin.klubs.edit', $klub) }}" class="edit">Edit</a>
                <form action="{{ route('admin.klubs.destroy', $klub) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" align="center">Data Kosong</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection

<style>
.alert {
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}
.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
</style>