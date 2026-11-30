<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../koneksi/login.php');
    exit;
}

require __DIR__ . '/../koneksi/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

$r = [
    'nama_tipe' => '', 'harga' => '', 'kamar_tidur' => '', 'kamar_mandi' => '',
    'luas_tanah' => '', 'luas_bangunan' => '', 'deskripsi' => '',
    'foto' => '', 'status' => 'tersedia',
];

$fotoTambahan = [];

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM perumahan WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$data) {
        header('Location: rumah_daftar.php');
        exit;
    }
    $r = $data;

    $q = mysqli_prepare($koneksi, 'SELECT id, nama_file FROM rumah_foto WHERE rumah_id = ? ORDER BY id');
    mysqli_stmt_bind_param($q, 'i', $id);
    mysqli_stmt_execute($q);
    $res = mysqli_stmt_get_result($q);
    while ($row = mysqli_fetch_assoc($res)) {
        $fotoTambahan[] = $row;
    }
    mysqli_stmt_close($q);
}

$judul = $id > 0 ? 'Edit Rumah' : 'Tambah Rumah';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <link rel="stylesheet" href="rumah.css">
</head>
<body>
<div class="rm-wrap">
    <div class="rm-atas">
        <h1><?= $judul ?></h1>
        <a href="rumah_daftar.php" class="rm-btn abu">Kembali</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="rm-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="rm-form" action="rumah_simpan.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="rm-field">
            <label>Nama / Tipe Rumah</label>
            <input type="text" name="nama_tipe" value="<?= htmlspecialchars($r['nama_tipe']) ?>" required>
        </div>

        <div class="rm-field">
            <label>Harga (angka saja, tanpa titik. Contoh: 1700000000)</label>
            <input type="number" name="harga" min="1" value="<?= htmlspecialchars((string) $r['harga']) ?>" required>
        </div>

        <div class="rm-grid">
            <div class="rm-field">
                <label>Kamar Tidur</label>
                <input type="number" name="kamar_tidur" min="0" value="<?= htmlspecialchars((string) $r['kamar_tidur']) ?>" required>
            </div>
            <div class="rm-field">
                <label>Kamar Mandi</label>
                <input type="number" name="kamar_mandi" min="0" value="<?= htmlspecialchars((string) $r['kamar_mandi']) ?>" required>
            </div>
            <div class="rm-field">
                <label>Luas Tanah (m²)</label>
                <input type="number" name="luas_tanah" min="0" value="<?= htmlspecialchars((string) $r['luas_tanah']) ?>" required>
            </div>
            <div class="rm-field">
                <label>Luas Bangunan (m²)</label>
                <input type="number" name="luas_bangunan" min="0" value="<?= htmlspecialchars((string) $r['luas_bangunan']) ?>" required>
            </div>
        </div>

        <div class="rm-field">
            <label>Deskripsi (tampil di popup Detail Unit)</label>
            <textarea name="deskripsi" rows="4"><?= htmlspecialchars((string) $r['deskripsi']) ?></textarea>
        </div>

        <div class="rm-field">
            <label>Status</label>
            <select name="status">
                <option value="tersedia" <?= $r['status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia (tampil di halaman utama)</option>
                <option value="terjual" <?= $r['status'] === 'terjual' ? 'selected' : '' ?>>Terjual (disembunyikan)</option>
            </select>
        </div>

        <div class="rm-field">
            <label>Foto Utama (JPG, PNG, WEBP, maks. 2 MB)<?= $id > 0 ? ' - kosongkan jika tidak ingin mengganti' : '' ?></label>
            <?php if ($r['foto'] !== ''): ?>
                <img class="rm-foto-lama" src="../halamanutama/asset/rumah/<?= htmlspecialchars($r['foto']) ?>" alt="Foto saat ini">
            <?php endif; ?>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" <?= $id === 0 ? 'required' : '' ?>>
        </div>

        <div class="rm-field">
            <label>Foto Tambahan (opsional, boleh pilih banyak, maks. 8 foto, masing-masing 2 MB)</label>

            <?php if ($fotoTambahan): ?>
                <div class="rm-galeri">
                    <?php foreach ($fotoTambahan as $ft): ?>
                        <label class="rm-galeri-item">
                            <img src="../halamanutama/asset/rumah/<?= htmlspecialchars($ft['nama_file']) ?>" alt="">
                            <span><input type="checkbox" name="hapus_foto[]" value="<?= (int) $ft['id'] ?>"> Hapus</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <input type="file" name="foto_tambahan[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>

        <button type="submit" class="rm-btn">Simpan</button>
    </form>
</div>
</body>
</html>