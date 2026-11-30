
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../koneksi/login.php');
    exit;
}

require __DIR__ . '/../koneksi/koneksi.php';

// Total booking
$hasilTotal = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM booking');
$totalBooking = (int) mysqli_fetch_assoc($hasilTotal)['total'];

// Daftar booking, terbaru di atas
$daftarBooking = mysqli_query($koneksi, 'SELECT * FROM booking ORDER BY tanggal_booking DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="dashbord.css">
</head>
<body>
    <h1>Selamat datang, <?= htmlspecialchars($_SESSION['admin_nama']) ?></h1>
    <div style="margin:20px 0;padding:16px;background:#eef4ff;border-radius:10px;display:inline-block;">
    <div style="font-size:13px;color:#555;">Total User yang Sudah Booking</div>
    <div style="font-size:32px;font-weight:700;"><?= $totalBooking ?></div>
</div>

<div style="overflow-x:auto;">
<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;min-width:800px;">
    <thead style="background:#f3f3f3;">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>No. Telepon</th>
            <th>Rumah</th>
            <th>Alamat</th>
            <th>Waktu Booking</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($totalBooking === 0): ?>
        <tr><td colspan="6" style="text-align:center;">Belum ada booking.</td></tr>
    <?php else: ?>
        <?php $no = 1; while ($b = mysqli_fetch_assoc($daftarBooking)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($b['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($b['no_telepon']) ?></td>
            <td><?= htmlspecialchars($b['rumah']) ?></td>
            <td>
                <?= htmlspecialchars($b['kelurahan_nama']) ?>,
                <?= htmlspecialchars($b['kecamatan_nama']) ?>,
                <?= htmlspecialchars($b['kabupaten_nama']) ?>,
                <?= htmlspecialchars($b['provinsi_nama']) ?>
            </td>
            <td><?= htmlspecialchars($b['tanggal_booking']) ?></td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>
</div>
    <a href="../halamanutama/index.php">Kembali ke Web</a>
    <a href="../koneksi/login.php">Kembali ke Login</a>
    <a href="rumah_daftar.php">Kelola Perumahan</a>
</body>
</html>