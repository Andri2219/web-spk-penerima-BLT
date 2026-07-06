<?php
require "include/conn.php";

$id_subcriteria = $_POST['id_subcriteria'];
$id_criteria = $_POST['id_criteria'];
$subcriteria = $_POST['subcriteria'];
$weight = $_POST['weight'];

$sql = "UPDATE saw_subcriterias SET 
    subcriteria = '$subcriteria', 
    weight = '$weight' 
    WHERE id_subcriteria = '$id_subcriteria'";

if ($db->query($sql)) {
    header("Location: subkriteria.php?pesan=berhasil_update");
} else {
    echo "Gagal mengupdate data: " . $db->error;
}
?>
