<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../koneksi/login.php');
    exit;
}

require __DIR__ . '/../koneksi/koneksi.php';

$hasil = mysqli_query($koneksi, 'SELECT * FROM perumahan ORDER BY id DESC');

$daftarNotif = [
    'tambah' => 'Rumah berhasil ditambahkan.',
    'ubah'   => 'Data rumah berhasil diperbarui.',
    'hapus'  => 'Rumah berhasil dihapus.',
];
$notif = $daftarNotif[$_GET['notif'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Perumahan</title>
    <link rel="stylesheet" href="rumah.css">
</head>
<body>
<div class="rm-wrap">
    <div class="rm-atas">
        <h1>Kelola Perumahan</h1>
        <div>
            <a href="dashboard.php" class="rm-btn abu">Kembali ke Dashboard</a>
            <a href="rumah_form.php" class="rm-btn">+ Tambah Rumah</a>
        </div>
    </div>

    <?php if ($notif): ?>
        <div class="rm-notif"><?= htmlspecialchars($notif) ?></div>
    <?php endif; ?>

    <div class="rm-tabel-wrap">
    <table class="rm-tabel">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama/Tipe</th>
                <th>Harga</th>
                <th>KT/KM</th>
                <th>LT/LB (m²)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
            <?php while ($r = mysqli_fetch_assoc($hasil)): ?>
            <tr>
                <td>
                    <?php if ($r['foto'] !== ''): ?>
                        <img src="../halamanutama/asset/rumah/<?= htmlspecialchars($r['foto']) ?>" alt="">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($r['nama_tipe']) ?></td>
                <td>Rp <?= number_format((int) $r['harga'], 0, ',', '.') ?></td>
                <td><?= (int) $r['kamar_tidur'] ?> / <?= (int) $r['kamar_mandi'] ?></td>
                <td><?= (int) $r['luas_tanah'] ?> / <?= (int) $r['luas_bangunan'] ?></td>
                <td><?= htmlspecialchars($r['status']) ?></td>
                <td>
                    <a href="rumah_form.php?id=<?= (int) $r['id'] ?>" class="rm-btn">Edit</a>
                    <form action="rumah_hapus.php" method="post" style="display:inline;"
                          onsubmit="return confirm('Yakin hapus rumah ini?');">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button type="submit" class="rm-btn merah">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">Belum ada data rumah.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>