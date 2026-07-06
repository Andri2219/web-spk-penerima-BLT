<!DOCTYPE html>
<html lang="en">
  <?php
  require "layout/head.php";
  require "include/conn.php";
  require "W.php"; // Bobot Kriteria (W)
  require "R.php"; // Matriks Nilai Alternatif (R)
  
  // Start session if not already started
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }
  ?>

  <body>
    <div id="app">
      <?php require "layout/sidebar.php"; ?>
      <div id="main">
        <header class="mb-3">
          <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
          </a>
        </header>
        <div class="page-heading">
          <h3>Nilai Preferensi (P)</h3>
        </div>
        <div class="page-content">
          <section class="row">
            <div class="col-12">
              <div class="card">

                <div class="card-header">
                  <h4 class="card-title">Tabel Nilai Preferensi (P) dan Ranking</h4>
                </div>
                <div class="card-content">
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover text-center align-middle">
                          <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Alternatif</th>
                            <th colspan="7">Kriteria</th>
                            <th rowspan="2">Hasil</th>
                            <th rowspan="2">Rank</th>
                          </tr>
                          <tr>
                            <th>C1</th>
                            <th>C2</th>
                            <th>C3</th>
                            <th>C4</th>
                            <th>C5</th>
                            <th>C6</th>
                            <th>C7</th>
                          </tr>

                      <?php
                      // Inisialisasi array preferensi dan bobot
                      $P = array();
                      $m = count($W);  // Jumlah kriteria
                      $no = 0;

                      // Menghitung nilai preferensi (P) untuk setiap alternatif
                      foreach ($R as $i => $r) {
                          $total = 0;
                          $row_values = [];

                          // Menampilkan hasil normalisasi R * W untuk setiap kriteria
                          $normalisasi_values = []; // Array untuk menyimpan hasil R * W per kriteria
                          for ($j = 0; $j < $m; $j++) {
                              $normalisasi_values[] = $r[$j] * $W[$j];  // Hasil normalisasi per kriteria
                              $total += $normalisasi_values[$j]; // Menjumlahkan hasil normalisasi
                          }

                          $P[$i] = $total;  // Menyimpan hasil preferensi untuk alternatif ke-$i
                      }

                      // Mengurutkan hasil preferensi (P) dari yang terbesar ke terkecil
                      $sorted_P = $P; 
                      arsort($sorted_P);  // Mengurutkan array P secara menurun

                      // Menghitung ranking berdasarkan urutan preferensi
                      $rank = 1;
                      $ranking = [];
                      foreach ($sorted_P as $i => $value) {
                          $ranking[$i] = $rank++;  // Menyimpan ranking berdasarkan urutan preferensi
                      }
                      
                      // MENYIMPAN HASIL KE SESSION
                      $_SESSION['preferensi'] = $P;
                      $_SESSION['ranking'] = $ranking;

                      // Menampilkan alternatif dengan ranking yang sesuai
                      $no = 0;
                      foreach ($P as $i => $value) {
                          echo "<tr class='center'>
                                    <td>" . (++$no) . "</td>
                                    <td>A{$i}</td>";

                          // Menampilkan hasil normalisasi R * W untuk setiap kriteria
                          foreach ($R[$i] as $r_value_key => $r_value) {
                              $normalisasi_value = round($r_value * $W[$r_value_key], 3);  // Perkalian R dengan W untuk kriteria ke-$r_value_key
                              echo "<td>" . $normalisasi_value . "</td>";
                          }

                          // Menampilkan hasil P (total) dan ranking sesuai urutan
                          echo "<td>" . round($P[$i], 3) . "</td>";
                          echo "<td>" . $ranking[$i] . "</td>";  // Menampilkan ranking
                          echo "</tr>";
                      }
                      ?>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <?php require "layout/footer.php"; ?>
      </div>
    </div>
    <?php require "layout/js.php"; ?>
  </body>
</html>