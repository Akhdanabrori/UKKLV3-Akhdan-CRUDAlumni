<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>DATA ALUMNI</h2>
<a class="tombol" href="create.php">Tambah Data</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Id Alumni</th>
        <th>Nama Lengkap</th>
        <th>Tahun Lulus</th>
        <th>Jurusan</th>
        <th>Pekerjaan Saat Ini</th>
        <th>Nomor Telepon</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM alumni ORDER BY id_alumni DESC");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?= $row['id_alumni']; ?></td>
        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
        <td><?= $row['tahun_lulus']; ?></td>
        <td><?= htmlspecialchars($row['jurusan']); ?></td>
        <td><?= htmlspecialchars($row['pekerjaan_saat_ini']); ?></td>
        <td><?= htmlspecialchars($row['nomor_telepon']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['alamat']); ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_alumni']; ?>" class="edit">Edit</a> |
            <a href="hapus.php?id=<?= $row['id_alumni']; ?>" onclick="return confirm('Hapus data ini?')" class="hapus">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
