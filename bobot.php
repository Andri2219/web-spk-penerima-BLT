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
        <h3> Kriteria</h3>
      </div>
      <div class="page-content">
        <section class="row">
          <div class="col-12">
            <div class="card">

              <div class="card-header">
                <h4 class="card-title">Tabel Bobot Kriteria</h4>
              </div>
              <div class="card-content">
                <div class="card-body">
                  <p class="card-text">Pengambil keputusan memberi bobot preferensi dari setiap kriteria dengan
                    masing-masing jenisnya (keuntungan/benefit atau biaya/cost):</p>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                      <tr class="text-center">
                        <th>No</th>
                        <th>Simbol</th>
                        <th>Kriteria</th>
                        <th>Bobot</th>
                        <th>Atribut</th>
                        <th>Aksi</th>
                      </tr>
                      <?php
                      $sql = 'SELECT id_criteria,criteria,weight,attribute FROM saw_criterias';
                      $result = $db->query($sql);
                      $i = 0;
                      while ($row = $result->fetch_object()) {
                        echo "<tr>
        <td class='text-center'>" . (++$i) . "</td>
        <td class='text-center'>C{$i}</td>
        <td>{$row->criteria}</td> <!-- Tidak diberi text-center -->
        <td class='text-center'>{$row->weight}</td>
        <td class='text-center'>{$row->attribute}</td>
        <td class='text-center'>
            <a href='bobot-edit.php?id={$row->id_criteria}' class='btn btn-info btn-sm'>
                <i class='bi bi-pencil-square me-1'></i>
            </a>
        </td>
      </tr>\n";
                      }
                      $result->free();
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