@extends('layouts.app')

@section('title', 'Football Press')

@section('content')
<section class="container">
    <!-- Hasil Pertandingan -->
    <div class="card">
        <h2>Hasil Pertandingan <span>La Liga Spanyol</span></h2>
        
        @foreach($pertandingan as $match)
        <div class="match" id="match{{ $match->id }}">
            <div class="team">
                <img src="{{ asset('CLUB/' . $match->klubHome->logo) }}" alt="{{ $match->klubHome->nama_klub }}">
                <p>{{ $match->klubHome->nama_klub }}</p>
            </div>
            <div class="score">{{ $match->skor_home }} - {{ $match->skor_away }}</div>
            <div class="team">
                <img src="{{ asset('CLUB/' . $match->klubAway->logo) }}" alt="{{ $match->klubAway->nama_klub }}">
                <p>{{ $match->klubAway->nama_klub }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Klasemen -->
    <div class="card klasemen">
        <h2>Klasemen <span>La Liga Spanyol</span></h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Klub</th>
                    <th>T</th>
                    <th>M</th>
                    <th>S</th>
                    <th>K</th>
                    <th>Poin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($klasemen as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <img src="{{ asset('CLUB/' . $data['klub']->logo) }}" alt="{{ $data['klub']->nama_klub }}">
                        {{ $data['klub']->nama_klub }}
                    </td>
                    <td>{{ $data['main'] }}</td>
                    <td>{{ $data['menang'] }}</td>
                    <td>{{ $data['seri'] }}</td>
                    <td>{{ $data['kalah'] }}</td>
                    <td><strong>{{ $data['poin'] }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pemimpin Statistik -->
    <div class="card">
        <h2>Pemimpin Statistik</h2>
        <p class="gol-pemain"><strong>Gol Pemain</strong></p>
        
        @foreach($topScorer as $index => $pemain)
        <div class="player" id="player{{ $index + 1 }}">
            <p><strong>{{ $index + 1 }}.</strong></p>
            <img src="{{ asset('PLAYER/' . $pemain->foto) }}" alt="{{ $pemain->nama_pemain }}">
            <p>{{ $pemain->nama_pemain }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- Toast Notification -->
<div id="toast"></div>

<!-- Custom Modal -->
<div class="modal" id="customModal">
    <div class="modal-content">
        <h3 id="modalTitle"></h3>
        <p id="modalMessage"></p>
        <div class="modal-buttons">
            <button class="modal-btn confirm" id="modalConfirm">Ya</button>
            <button class="modal-btn cancel" id="modalCancel">Tidak</button>
        </div>
    </div>
</div>

<!-- Keyboard Shortcuts Hint -->
<div class="keyboard-hint" id="keyboardHint">
    Shortcuts: Ctrl+S (Search) | Ctrl+D (Theme) | Esc (Clear)
</div>
@endsection