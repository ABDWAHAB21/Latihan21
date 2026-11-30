<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../koneksi/koneksi.php';

function balas($ok, $pesan, $kode = 200) {
    http_response_code($kode);
    echo json_encode(['ok' => $ok, 'pesan' => $pesan]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    balas(false, 'Metode tidak diizinkan.', 405);
}

$nama      = trim($_POST['nama_lengkap'] ?? '');
$telepon   = trim($_POST['no_telepon'] ?? '');
$provinsi  = trim($_POST['provinsi_nama'] ?? '');
$kabupaten = trim($_POST['kabupaten_nama'] ?? '');
$kecamatan = trim($_POST['kecamatan_nama'] ?? '');
$kelurahan = trim($_POST['kelurahan_nama'] ?? '');
$rumah     = trim($_POST['rumah'] ?? '');

if ($nama === '' || $telepon === '' || $provinsi === '' ||
    $kabupaten === '' || $kecamatan === '' || $kelurahan === '') {
    balas(false, 'Lengkapi semua data, termasuk pilihan wilayah.', 422);
}

if (!preg_match('/^[0-9+\- ]{8,20}$/', $telepon)) {
    balas(false, 'Nomor telepon tidak valid.', 422);
}

$stmt = mysqli_prepare(
    $koneksi,
    'INSERT INTO booking (nama_lengkap, no_telepon, provinsi_nama, kabupaten_nama, kecamatan_nama, kelurahan_nama, rumah)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);

if (!$stmt) {
    error_log('Booking prepare gagal: ' . mysqli_error($koneksi));
    balas(false, 'Terjadi kesalahan server.', 500);
}

mysqli_stmt_bind_param($stmt, 'sssssss', $nama, $telepon, $provinsi, $kabupaten, $kecamatan, $kelurahan, $rumah);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    balas(true, 'Booking berhasil! Kami akan segera menghubungi Anda.');
}

error_log('Booking gagal: ' . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);
balas(false, 'Booking gagal. Coba lagi.', 500);