<?php
require_once "koneksi.php";

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $query = "DELETE FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: tabel.php");
        exit;
    } else {
        die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
    }
} else {
    header("Location: tabel.php");
    exit;
}
?>