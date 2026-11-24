<?php

require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Query error: " . mysqli_error($koneksi));
}

$jumlah = mysqli_num_rows($hasil);
echo $jumlah;

?>