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
        <h3>Subkriteria</h3>
      </div>
      <div class="page-content">
        <section class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title">Tabel Subkriteria</h4>
              </div>
              <div class="card-content">
                <div class="card-body">
                  <p class="card-text">
                    Berikut adalah daftar subkriteria untuk setiap kriteria yang digunakan dalam pengambilan keputusan:
                  </p>
                </div>
                <div class="card-body">
                  <?php
                  $sql_kriteria = "SELECT * FROM saw_criterias";
                  $result_kriteria = $db->query($sql_kriteria);
                  while ($kriteria = $result_kriteria->fetch_object()) {
                      echo "<h5>{$kriteria->criteria} (Bobot: {$kriteria->weight})</h5>";
                      $sql_sub = "SELECT * FROM saw_subcriterias WHERE id_criteria = {$kriteria->id_criteria}";
                      $result_sub = $db->query($sql_sub);
                      if ($result_sub->num_rows > 0) {
                          echo "<div class='table-responsive'><table class='table table-bordered table-striped table-hover  align-middle'>";
                          echo "<thead><tr class='text-center'><th>No</th><th>Subkriteria</th><th>Bobot</th><th>Aksi</th></tr></thead><tbody>";
                          $no = 1;
                          while ($sub = $result_sub->fetch_object()) {
                              echo "<tr>
                                <td class='text-center'>{$no}</td>
                                <td>{$sub->subcriteria}</td>
                                <td class='text-center'>{$sub->weight}</td>
                                <td class='text-center'><a href='subkriteria-edit.php?id={$sub->id_subcriteria}' class='btn btn-info btn-sm'>Edit</a></td>
                              </tr>";
                              $no++;
                          }
                          echo "</tbody></table></div>";
                      } else {
                          echo "<p class='text-muted'>Belum ada subkriteria.</p>";
                      }
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
  <?php require "layout/js.php"; ?>
</body>
</html>
