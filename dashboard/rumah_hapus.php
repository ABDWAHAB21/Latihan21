<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../koneksi/login.php');
    exit;
}

require __DIR__ . '/../koneksi/koneksi.php';

$folderFoto = __DIR__ . '/../halamanutama/asset/rumah/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        $cek = mysqli_prepare($koneksi, 'SELECT foto FROM perumahan WHERE id = ?');
        mysqli_stmt_bind_param($cek, 'i', $id);
        mysqli_stmt_execute($cek);
        $data = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
        mysqli_stmt_close($cek);

        if ($data) {
            // Kumpulkan nama semua foto sebelum barisnya hilang
            $semuaFile = [$data['foto']];
            $f = mysqli_prepare($koneksi, 'SELECT nama_file FROM rumah_foto WHERE rumah_id = ?');
            mysqli_stmt_bind_param($f, 'i', $id);
            mysqli_stmt_execute($f);
            $res = mysqli_stmt_get_result($f);
            while ($row = mysqli_fetch_assoc($res)) {
                $semuaFile[] = $row['nama_file'];
            }
            mysqli_stmt_close($f);

            // Hapus baris foto tambahan, lalu baris rumah
            $h1 = mysqli_prepare($koneksi, 'DELETE FROM rumah_foto WHERE rumah_id = ?');
            mysqli_stmt_bind_param($h1, 'i', $id);
            mysqli_stmt_execute($h1);
            mysqli_stmt_close($h1);

            $h2 = mysqli_prepare($koneksi, 'DELETE FROM perumahan WHERE id = ?');
            mysqli_stmt_bind_param($h2, 'i', $id);
            $berhasil = mysqli_stmt_execute($h2);
            mysqli_stmt_close($h2);

            if ($berhasil) {
                foreach ($semuaFile as $nama) {
                    if ($nama !== '' && is_file($folderFoto . basename($nama))) {
                        unlink($folderFoto . basename($nama));
                    }
                }
            }
        }
    }
}

header('Location: rumah_daftar.php?notif=hapus');
exit;