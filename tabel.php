<?php
require_once "koneksi.php";
session_start();
require_once "auth.php";

$query = mysqli_query($koneksi, "SELECT * FROM anggota");
$data_anggota = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
</head>

<body>
    <h2>SELAMAT DATANG <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <h2>Daftar Anggota Perpustakaan</h2>
    <a href="form_anggota.php">+ Tambah Data</a>
    <br><br>

    <form action="logout.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>No Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data_anggota)): ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data anggota.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach ($data_anggota as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['no_anggota']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_anggota']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td>
                            <form action="hapus_anggota.php" method="post" style="display: inline;"
                                onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                        <td>
                            <a href="edit_anggota.php?id=<?= htmlspecialchars($row['id']) ?>">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>