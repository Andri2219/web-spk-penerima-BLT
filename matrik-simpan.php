<?php
require "include/conn.php";

$id_alternative = $_POST['id_alternative'];
$subkriteria = $_POST['subkriteria']; // array: key=id_criteria, value=id_subcriteria

foreach ($subkriteria as $id_criteria => $id_subcriteria) {
    // Ambil nilai bobot (weight) dari tabel saw_subcriterias
    $sql_value = "SELECT weight FROM saw_subcriterias WHERE id_subcriteria = ?";
    $stmt_value = $db->prepare($sql_value);
    $stmt_value->bind_param("i", $id_subcriteria);
    $stmt_value->execute();
    $stmt_value->bind_result($weight);
    $stmt_value->fetch();
    $stmt_value->close();

    // Simpan ke tabel nilai atau saw_evaluations
    $stmt = $db->prepare("INSERT INTO saw_evaluations (id_alternative, id_criteria, id_subcriteria, value) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $id_alternative, $id_criteria, $id_subcriteria, $weight);
    $stmt->execute();
}

if ($stmt) {
    // Redirect ke halaman matrik.php setelah berhasil
    header("location:./matrik.php");
} else {
    // Menampilkan error jika gagal
    echo "Error: " . $db->error;
}
?>
