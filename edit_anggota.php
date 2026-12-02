<?php
require_once "koneksi.php";

if (!isset($_GET["id"])) {
    header("Location: tabel.php");
    exit;
}

$id = $_GET["id"];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$anggota = mysqli_fetch_assoc($result);

if (!$anggota) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Data Anggota</title>
</head>

<body>
    <h2>Edit Anggota Perpustakaan</h2>
    <a href="tabel.php">Kembali</a>
    <br><br>

    <form action="proses_edit.php" method="get">
        <input type="hidden" name="id" value="<?= $anggota['id']; ?>">

        <label>No Anggota:</label><br>
        <input type="text" name="no_anggota" value="<?= $anggota['no_anggota']; ?>" required><br><br>

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="<?= $anggota['nama_lengkap']; ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $anggota['email']; ?>" required><br><br>

        <label>No HP:</label><br>
        <input type="text" name="no_hp" value="<?= $anggota['no_hp']; ?>" required><br><br>

        <label>Jenis Anggota:</label><br>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa" <?= ($anggota['jenis_anggota'] == 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa
            </option>
            <option value="Dosen" <?= ($anggota['jenis_anggota'] == 'Dosen') ? 'selected' : ''; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?= ($anggota['jenis_anggota'] == 'Tenaga Kependidikan') ? 'selected' : ''; ?>>Tenaga Kependidikan</option>
        </select><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required><?= $anggota['alamat']; ?></textarea><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>

</html>