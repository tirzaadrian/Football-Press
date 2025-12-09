<?php
include 'header.php';
// halaman ini menggunakan header.php (karena kamu minta header/footer hanya index & dashboard)
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}
?>
<main class="dashboard">
  <!-- MAIN CONTENT (sama dengan Dashboard.html asli) -->
  <section class="match-result card">
    <h3>Hasil pertandingan - Liga Spanyol</h3>

    <div class="match">
      <p>FT | Jum, 26/9</p>
      <div class="team">
        <img src="CLUB/Real Oviedo.png" class="team-logo" />
        <span>Real Oviedo</span>
      </div>
      <span class="score">1</span>

      <div class="team">
        <img src="CLUB/FC Barca.png" class="team-logo" />
        <span>FC Barcelona</span>
      </div>
      <span class="score">3</span>
    </div>

    <div class="match">
      <p>FT | Jum, 27/9</p>
      <div class="team">
        <img src="CLUB/Atletico.png" class="team-logo" />
        <span>Atletico Madrid</span>
      </div>
      <span class="score">5</span>

      <div class="team">
        <img src="CLUB/image-removebg-preview (5).png" class="team-logo" />
        <span>Real Madrid</span>
      </div>
      <span class="score">2</span>
    </div>
  </section>

  <section class="dashboard-grid">
    <div class="card klasemen">
      <h3>Klasemen - Liga Spanyol</h3>
      <table>
        <tr>
          <th>#</th><th>Klub</th><th>T</th><th>M</th><th>S</th><th>K</th><th>Poin</th>
        </tr>
        <tr>
          <td>1.</td>
          <td><img src="CLUB/FC Barca.png" class="table-logo" />FC Barcelona</td>
          <td>7</td><td>6</td><td>0</td><td>1</td><td>18</td>
        </tr>
        <tr>
          <td>2.</td>
          <td><img src="CLUB/image-removebg-preview (5).png" class="table-logo" />Real Madrid</td>
          <td>7</td><td>5</td><td>1</td><td>1</td><td>16</td>
        </tr>
        <tr>
          <td>3.</td>
          <td><img src="CLUB/Atletico.png" class="table-logo" />Atletico Madrid</td>
          <td>7</td><td>5</td><td>1</td><td>1</td><td>16</td>
        </tr>
      </table>
    </div>

    <div class="card statistik">
      <h3>Pemimpin Statistik</h3>
      <div class="player">
        <img src="PLAYER/Mbappe.png" class="player-photo" />
        <p>1. Kylian Mbappe</p>
      </div>
      <div class="player">
        <img src="PLAYER/Julian Alvarez.png" class="player-photo" />
        <p>2. Julian Alvarez</p>
      </div>
      <div class="player">
        <img src="PLAYER/Etta Yong.png" class="player-photo" />
        <p>3. Etta Eyong</p>
      </div>
    </div>

    <div class="card highlight">
      <h3>Highlight</h3>
      <div class="highlight-item">
        <img src="HIGHTLIGHT/Highlight Atletico.png" class="highlight-img" />
        <p>Sekian lama tak cetak gol kini kembali bersinar!</p>
      </div>
      <div class="highlight-item">
        <img src="HIGHTLIGHT/Super Big Match FCB vs PSG.png" class="highlight-img" />
        <p>Super Big match mempertemukan klub besar!</p>
      </div>
    </div>
  </section>
</main>

<?php
include 'footer.php';
?>
