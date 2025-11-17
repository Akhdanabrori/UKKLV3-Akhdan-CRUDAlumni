<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM alumni WHERE id_alumni = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $stmt = mysqli_prepare($koneksi, "UPDATE alumni SET nama_lengkap=?, tahun_lulus=?, jurusan=?, pekerjaan_saat_ini=?, nomor_telepon=?, email=?, alamat=? WHERE id_alumni=?");
    mysqli_stmt_bind_param(
        $stmt,
        "sisssssi",
        $_POST['nama_lengkap'],
        $_POST['tahun_lulus'],
        $_POST['jurusan'],
        $_POST['pekerjaan_saat_ini'],
        $_POST['nomor_telepon'],
        $_POST['email'],
        $_POST['alamat'],
        $_POST['id_alumni']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>EDIT DATA ALUMNI</h2>

<form method="POST">
    <input type="hidden" name="id_alumni" value="<?= $row['id_alumni']; ?>">

    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required><br><br>

    <label>Tahun Lulus</label>
    <input type="number" name="tahun_lulus" value="<?= $row['tahun_lulus']; ?>" required><br><br>

    <label>Jurusan</label>
    <input type="text" name="jurusan" value="<?= htmlspecialchars($row['jurusan']); ?>" required><br><br>

    <label>Pekerjaan Saat Ini</label>
    <input type="text" name="pekerjaan_saat_ini" value="<?= htmlspecialchars($row['pekerjaan_saat_ini']); ?>" required><br><br>

    <label>Nomor Telepon</label>
    <input type="text" name="nomor_telepon" value="<?= htmlspecialchars($row['nomor_telepon']); ?>" required><br><br>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" required><br><br>

    <label>Alamat</label>
    <textarea name="alamat" required><?= htmlspecialchars($row['alamat']); ?></textarea><br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php" class="tombol">Kembali</a>
</form>
</body>
</html>
