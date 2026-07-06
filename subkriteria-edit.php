<?php
require "include/conn.php";
$id = $_GET['id'];
$sql = "SELECT * FROM saw_subcriterias WHERE id_subcriteria = '$id'";
$result = $db->query($sql);
$row = $result->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">
<?php require "layout/head.php"; ?>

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
                <h3>Edit Subkriteria</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Form Edit Subkriteria</h4>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <form action="subkriteria-edit-act.php" method="POST">
                                        <input type="hidden" name="id_subcriteria" value="<?= $row['id_subcriteria']; ?>">

                                        <div class="form-group">
                                            <label for="id_criteria">ID Kriteria</label>
                                            <input type="text" class="form-control" name="id_criteria" value="<?= $row['id_criteria']; ?>" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="subcriteria">Nama Subkriteria</label>
                                            <input type="text" class="form-control" name="subcriteria" value="<?= $row['subcriteria']; ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="value">Nilai Subkriteria</label>
                                            <input type="number" class="form-control" name="weight" value="<?= $row['weight']; ?>" step="0.01" required>
                                        </div>

                                        <div class="form-group">
                                            <input type="submit" class="btn btn-info btn-sm" value="Simpan Perubahan">
                                        </div>
                                    </form>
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
