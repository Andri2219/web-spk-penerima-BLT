<!DOCTYPE html>
<html lang="en">
<?php
require "layout/head.php";
require "include/conn.php";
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
        <h3>Matriks</h3>
      </div>
      <div class="page-content">
        <section class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title">Matriks Keputusan (X) &amp; Ternormalisasi (R)</h4>
              </div>
              <div class="card-content">
                <div class="card-body">
                  <button type="button" class="btn btn-outline-success btn-sm m-2" data-bs-toggle="modal" data-bs-target="#inlineForm"> <i class="bi bi-plus-circle"></i>
                    Tambah Alternatif
                  </button>


                  <h5 class="text-primary fw-bold">Matriks Keputusan (X)</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover text-center align-middle">

                      <tr>
                        <th rowspan="2">Alternatif</th>
                        <th colspan="7">Kriteria</th>
                        <th rowspan="2">Aksi</th>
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
                      $sql = "SELECT 
                            a.id_alternative,
                            alt.name,
                            SUM(IF(sc.id_criteria=1, sc.weight, 0)) AS C1,
                            SUM(IF(sc.id_criteria=2, sc.weight, 0)) AS C2,
                            SUM(IF(sc.id_criteria=3, sc.weight, 0)) AS C3,
                            SUM(IF(sc.id_criteria=4, sc.weight, 0)) AS C4,
                            SUM(IF(sc.id_criteria=5, sc.weight, 0)) AS C5,
                            SUM(IF(sc.id_criteria=6, sc.weight, 0)) AS C6,
                            SUM(IF(sc.id_criteria=7, sc.weight, 0)) AS C7
                          FROM saw_evaluations a
                          JOIN saw_subcriterias sc ON a.id_subcriteria = sc.id_subcriteria
                          JOIN saw_alternatives alt ON a.id_alternative = alt.id_alternative
                          GROUP BY a.id_alternative
                          ORDER BY a.id_alternative";

                      $result = $db->query($sql);
                      $X = [];
                      while ($row = $result->fetch_object()) {
                        $X[$row->id_alternative] = [$row->C1, $row->C2, $row->C3, $row->C4, $row->C5, $row->C6, $row->C7];
                        echo "<tr>
                              <th>A{$row->id_alternative}</th>
                              <td>{$row->C1}</td>
                              <td>{$row->C2}</td>
                              <td>{$row->C3}</td>
                              <td>{$row->C4}</td>
                              <td>{$row->C5}</td>
                              <td>{$row->C6}</td>
                              <td>{$row->C7}</td>
                              <td>
        <div class='btn-group mb-1'>
        <div class='dropdown'>
            <button class='btn btn-primary dropdown-toggle me-1 btn-sm' type='button'
                id='dropdownMenuButton' data-bs-toggle='dropdown'
                aria-haspopup='true' aria-expanded='false'>
           <i class='bi bi-gear-fill me-1'></i>
</button>
            <div class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                <a class='dropdown-item' href='alternatif-edit.php?id={$row->id_alternative}'><i class='bi bi-pencil-square me-1'></i>Edit</a>
                <a class='dropdown-item text-danger' href='keputusan-hapus.php?id={$row->id_alternative}'><i class='bi bi-trash me-1'></i>Hapus</a>
            </div>
        </div>
    </div>
   
                            </tr>";
                      }
                      ?>
                    </table>


                    <h5 class="text-success fw-bold">Matriks Ternormalisasi (R)</h5>
                    <div class="table-responsive">
                      <table class="table table-bordered table-striped table-hover text-center align-middle">

                        <tr>
                          <th rowspan="2">Alternatif</th>
                          <th colspan="7">Kriteria</th>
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

                        // Ambil atribut (cost/benefit) dari kriteria
                        $atribut = [];
                        $sqlAttr = "SELECT id_criteria, attribute FROM saw_criterias";
                        $resAttr = $db->query($sqlAttr);
                        while ($row = $resAttr->fetch_object()) {
                          $atribut[$row->id_criteria] = $row->attribute;
                        }

                        // Hitung min dan max dari X
                        $min = $max = [];
                        for ($j = 0; $j < 7; $j++) {
                          $col = array_column($X, $j); // Ambil nilai untuk masing-masing kolom
                          $min[$j] = min($col); // Nilai minimum
                          $max[$j] = max($col); // Nilai maksimum
                        }

                        // Matriks Ternormalisasi (R)
                        foreach ($X as $alt => $nilai) {
                          echo "<tr><th>A{$alt}</th>";

                          // Normalisasi
                          for ($j = 0; $j < 7; $j++) {
                            // Cek apakah atributnya 'benefit' atau 'cost'
                            if ($atribut[$j + 1] == 'benefit') {
                              // Jika benefit: Rij = Xij / max(Xij)
                              $norm = $max[$j] ? $nilai[$j] / $max[$j] : 0;
                            } else {
                              // Jika cost: Rij = min(Xij) / Xij
                              $norm = $nilai[$j] ? $min[$j] / $nilai[$j] : 0;
                            }
                            echo "<td>" . round($norm, 3) . "</td>"; // Format angka hingga 3 desimal
                          }
                          echo "</tr>";
                        }
                        ?>

                      </table>
                    </div>
                  </div>
                </div>
        </section>
      </div>
      <?php require "layout/footer.php"; ?>
    </div>
  </div>


  <div class="modal fade text-left" id="inlineForm" tabindex="-1" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel33">Isi Nilai Kandidat</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="matrik-simpan.php" method="POST">
          <div class="modal-body">
            <!-- Nama Kandidat -->
            <div class="mb-3">
              <label class="form-label">Nama Kandidat:</label>
              <select class="form-select" name="id_alternative" required>
                <!-- Pilihan default "Pilih Kandidat" -->
                <option value="">-- Pilih Kandidat --</option>

                <?php
                $sql = 'SELECT id_alternative, name FROM saw_alternatives';
                $result = $db->query($sql);
                while ($row = $result->fetch_object()) {
                  // Menampilkan kandidat lain
                  echo '<option value="' . $row->id_alternative . '">' . $row->name . '</option>';
                }
                ?>
              </select>
            </div>


            <!-- Grid 2 Kolom untuk Kriteria -->
            <div class="row">
              <?php
              $sql_kriteria = 'SELECT * FROM saw_criterias';
              $result_kriteria = $db->query($sql_kriteria);
              while ($kriteria = $result_kriteria->fetch_object()) {
                echo '<div class="col-md-6 mb-3">';
                echo '<label class="form-label">' . $kriteria->criteria . ':</label>';
                echo '<select class="form-select" name="subkriteria[' . $kriteria->id_criteria . ']" required>';
                echo '<option value="">-- Pilih Subkriteria --</option>';

                $sql_sub = 'SELECT * FROM saw_subcriterias WHERE id_criteria = ' . $kriteria->id_criteria;
                $result_sub = $db->query($sql_sub);
                while ($sub = $result_sub->fetch_object()) {
                  echo '<option value="' . $sub->id_subcriteria . '">' . $sub->subcriteria . '</option>';
                }

                echo '</select>';
                echo '</div>';
              }
              ?>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  <?php require "layout/js.php"; ?>
</body>

</html>