<?php
require_once "koneksi.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $no_anggota = $_GET["no_anggota"];
    $nama_lengkap = $_GET["nama_lengkap"];
    $email = $_GET["email"];
    $no_hp = $_GET["no_hp"];
    $jenis_anggota = $_GET["jenis_anggota"];
    $alamat = $_GET["alamat"];

    $query = "UPDATE anggota SET 
                no_anggota = ?, 
                nama_lengkap = ?, 
                email = ?, 
                no_hp = ?, 
                jenis_anggota = ?, 
                alamat = ? 
              WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $no_anggota,
        $nama_lengkap,
        $email,
        $no_hp,
        $jenis_anggota,
        $alamat,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: tabel.php");
        exit;
    } else {
        die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
    }
} else {
    header("Location: tabel.php");
    exit;
}
?>