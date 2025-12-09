<?php
include 'header.php';
?>

<!-- Main Section (sama persis isi index.html) -->
<main>
  <section class="container">
    <!-- Hasil Pertandingan -->
    <div class="card">
      <h2>Hasil Pertandingan <span>La Liga Spanyol</span></h2>

      <div class="match" id="match1">
        <div class="team">
          <img src="CLUB/Real Oviedo.png" alt="Oviedo" />
          <p>Real Oviedo</p>
        </div>
        <div class="score">1 - 3</div>
        <div class="team">
          <img src="CLUB/FC Barca.png" alt="Barcelona" />
          <p>FC Barcelona</p>
        </div>
      </div>

      <div class="match" id="match2">
        <div class="team">
          <img src="CLUB/Atletico.png" alt="Atletico" />
          <p>Atletico Madrid</p>
        </div>
        <div class="score">5 - 2</div>
        <div class="team">
          <img src="CLUB/image-removebg-preview (5).png" alt="Real Madrid" />
          <p>Real Madrid</p>
        </div>
      </div>
    </div>

    <!-- Klasemen -->
    <div class="card klasemen">
      <h2>Klasemen <span>La Liga Spanyol</span></h2>
      <table>
        <tr>
          <th>#</th>
          <th>Klub</th>
          <th>T</th>
          <th>M</th>
          <th>K</th>
          <th>Poin</th>
        </tr>
        <tr>
          <td>1</td>
          <td><img src="CLUB/image-removebg-preview (5).png"> Real Madrid</td>
          <td>8</td><td>2</td><td>1</td><td>26</td>
        </tr>
        <tr>
          <td>2</td>
          <td><img src="CLUB/FC Barca.png"> Barcelona</td>
          <td>7</td><td>2</td><td>2</td><td>23</td>
        </tr>
        <tr>
          <td>3</td>
          <td><img src="CLUB/Atletico.png"> Atletico Madrid</td>
          <td>6</td><td>3</td><td>2</td><td>21</td>
        </tr>
      </table>
    </div>

    <!-- Pemimpin Statistik -->
    <div class="card">
      <h2>Pemimpin Statistik</h2>
      <p class="gol-pemain"><strong>Gol Pemain</strong></p>

      <div class="player" id="player1">
        <p><strong>1.</strong></p>
        <img src="PLAYER/Mbappe.png" alt="Kylian Mbappe" />
        <p>Kylian Mbappé</p>
      </div>

      <div class="player" id="player2">
        <p><strong>2.</strong></p>
        <img src="PLAYER/Julian Alvarez.png" alt="Julian Alvarez" />
        <p>Julian Alvarez</p>
      </div>

      <div class="player" id="player3">
        <p><strong>3.</strong></p>
        <img src="PLAYER/Etta Yong.png" alt="Etta Yong" />
        <p>Etta Yong</p>
      </div>
    </div>
  </section>
</main>

<!-- Toast Notification -->
<div id="toast"></div>

<!-- Custom Modal -->
<div class="modal" id="customModal">
  <div class="modal-content">
    <h3 id="modalTitle">Konfirmasi</h3>
    <p id="modalMessage">Apakah Anda yakin?</p>
    <div class="modal-buttons">
      <button class="modal-btn confirm" id="modalConfirm">Ya</button>
      <button class="modal-btn cancel" id="modalCancel">Tidak</button>
    </div>
  </div>
</div>

<!-- Keyboard Shortcuts Hint -->
<div class="keyboard-hint" id="keyboardHint">
  ⌨️ Shortcuts: Ctrl+S (Search) | Ctrl+D (Theme) | Esc (Clear)
</div>

<?php
include 'footer.php';
?>
