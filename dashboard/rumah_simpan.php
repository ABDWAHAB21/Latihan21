<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../koneksi/login.php');
    exit;
}

require __DIR__ . '/../koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rumah_daftar.php');
    exit;
}

$folderFoto   = __DIR__ . '/../halamanutama/asset/rumah/';
$maksTambahan = 8;

// Memeriksa dan menyimpan satu foto. Mengembalikan nama file baru, atau null jika tidak ada foto dipilih.
function prosesFoto(array $file, string $folder): ?string
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Unggah foto gagal (kode ' . $file['error'] . ').');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception('Ukuran tiap foto maksimal 2 MB.');
    }

    $info = getimagesize($file['tmp_name']);
    $izin = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    if ($info === false || !isset($izin[$info[2]])) {
        throw new Exception('File harus berupa gambar JPG, PNG, atau WEBP.');
    }

    $namaBaru = bin2hex(random_bytes(12)) . '.' . $izin[$info[2]];

    if (!move_uploaded_file($file['tmp_name'], $folder . $namaBaru)) {
        throw new Exception('Foto gagal disimpan. Periksa folder asset/rumah.');
    }
    return $namaBaru;
}

function hapusFile(string $folder, string $nama): void
{
    if ($nama !== '' && is_file($folder . basename($nama))) {
        unlink($folder . basename($nama));
    }
}

// Mengubah susunan $_FILES untuk input multiple menjadi daftar file biasa
function rapikanFiles(array $f): array
{
    $hasil = [];
    if (!isset($f['name']) || !is_array($f['name'])) {
        return $hasil;
    }
    foreach ($f['name'] as $i => $n) {
        $hasil[] = [
            'name'     => $n,
            'tmp_name' => $f['tmp_name'][$i],
            'error'    => $f['error'][$i],
            'size'     => $f['size'][$i],
        ];
    }
    return $hasil;
}

function simpanTambahan($koneksi, int $idRumah, array $daftarNama): void
{
    $stmt = mysqli_prepare($koneksi, 'INSERT INTO rumah_foto (rumah_id, nama_file) VALUES (?, ?)');
    foreach ($daftarNama as $n) {
        mysqli_stmt_bind_param($stmt, 'is', $idRumah, $n);
        mysqli_stmt_execute($stmt);
    }
    mysqli_stmt_close($stmt);
}

$id        = (int) ($_POST['id'] ?? 0);
$nama      = trim($_POST['nama_tipe'] ?? '');
$harga     = $_POST['harga'] ?? '';
$kt        = $_POST['kamar_tidur'] ?? '';
$km        = $_POST['kamar_mandi'] ?? '';
$lt        = $_POST['luas_tanah'] ?? '';
$lb        = $_POST['luas_bangunan'] ?? '';
$deskripsi = trim($_POST['deskripsi'] ?? '');
$status    = $_POST['status'] ?? '';

$balik   = 'rumah_form.php' . ($id > 0 ? '?id=' . $id . '&' : '?');
$dicatat = []; // semua file yang baru tersimpan, dibersihkan jika ada error

try {
    if ($nama === '') {
        throw new Exception('Nama/tipe rumah wajib diisi.');
    }
    foreach ([$harga, $kt, $km, $lt, $lb] as $angka) {
        if (!ctype_digit((string) $angka)) {
            throw new Exception('Harga, kamar, dan luas harus berupa angka bulat (tanpa titik/koma).');
        }
    }
    if ((int) $harga < 1) {
        throw new Exception('Harga harus lebih dari 0.');
    }
    if (!in_array($status, ['tersedia', 'terjual'], true)) {
        throw new Exception('Status tidak valid.');
    }

    $harga = (int) $harga; $kt = (int) $kt; $km = (int) $km; $lt = (int) $lt; $lb = (int) $lb;

    // Foto tambahan yang dipilih (abaikan input kosong)
    $daftarTambahan = array_values(array_filter(
        rapikanFiles($_FILES['foto_tambahan'] ?? []),
        function ($f) { return $f['error'] !== UPLOAD_ERR_NO_FILE; }
    ));
    $hapusIds = array_unique(array_map('intval', (array) ($_POST['hapus_foto'] ?? [])));

    // Batas jumlah foto tambahan
    $sudahAda = 0;
    if ($id > 0) {
        $c = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS n FROM rumah_foto WHERE rumah_id = ?');
        mysqli_stmt_bind_param($c, 'i', $id);
        mysqli_stmt_execute($c);
        $sudahAda = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($c))['n'];
        mysqli_stmt_close($c);
    }
    $sisa = max(0, $sudahAda - count($hapusIds));
    if ($sisa + count($daftarTambahan) > $maksTambahan) {
        throw new Exception('Foto tambahan maksimal ' . $maksTambahan . ' per rumah.');
    }

    // Simpan file ke folder
    $fotoBaru = prosesFoto($_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE], $folderFoto);
    if ($fotoBaru !== null) {
        $dicatat[] = $fotoBaru;
    }
    $namaTambahan = [];
    foreach ($daftarTambahan as $f) {
        $n = prosesFoto($f, $folderFoto);
        if ($n !== null) {
            $dicatat[]      = $n;
            $namaTambahan[] = $n;
        }
    }

    if ($id === 0) {
        // ===== TAMBAH =====
        if ($fotoBaru === null) {
            throw new Exception('Foto utama rumah wajib diunggah.');
        }
        $stmt = mysqli_prepare($koneksi,
            'INSERT INTO perumahan (nama_tipe, harga, kamar_tidur, kamar_mandi, luas_tanah, luas_bangunan, deskripsi, foto, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'siiiiisss', $nama, $harga, $kt, $km, $lt, $lb, $deskripsi, $fotoBaru, $status);

        if (!mysqli_stmt_execute($stmt)) {
            error_log('Tambah rumah gagal: ' . mysqli_stmt_error($stmt));
            throw new Exception('Data gagal disimpan.');
        }
        $idBaru = mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt);

        simpanTambahan($koneksi, $idBaru, $namaTambahan);

        header('Location: rumah_daftar.php?notif=tambah');
        exit;
    }

    // ===== EDIT =====
    $cek = mysqli_prepare($koneksi, 'SELECT foto FROM perumahan WHERE id = ?');
    mysqli_stmt_bind_param($cek, 'i', $id);
    mysqli_stmt_execute($cek);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
    mysqli_stmt_close($cek);

    if (!$lama) {
        throw new Exception('Data rumah tidak ditemukan.');
    }

    if ($fotoBaru !== null) {
        $stmt = mysqli_prepare($koneksi,
            'UPDATE perumahan SET nama_tipe=?, harga=?, kamar_tidur=?, kamar_mandi=?, luas_tanah=?, luas_bangunan=?, deskripsi=?, status=?, foto=? WHERE id=?');
        mysqli_stmt_bind_param($stmt, 'siiiiisssi', $nama, $harga, $kt, $km, $lt, $lb, $deskripsi, $status, $fotoBaru, $id);
    } else {
        $stmt = mysqli_prepare($koneksi,
            'UPDATE perumahan SET nama_tipe=?, harga=?, kamar_tidur=?, kamar_mandi=?, luas_tanah=?, luas_bangunan=?, deskripsi=?, status=? WHERE id=?');
        mysqli_stmt_bind_param($stmt, 'siiiiissi', $nama, $harga, $kt, $km, $lt, $lb, $deskripsi, $status, $id);
    }

    if (!mysqli_stmt_execute($stmt)) {
        error_log('Ubah rumah gagal: ' . mysqli_stmt_error($stmt));
        throw new Exception('Data gagal diperbarui.');
    }
    mysqli_stmt_close($stmt);

    // Hapus foto tambahan yang dicentang
    foreach ($hapusIds as $fid) {
        $s = mysqli_prepare($koneksi, 'SELECT nama_file FROM rumah_foto WHERE id = ? AND rumah_id = ?');
        mysqli_stmt_bind_param($s, 'ii', $fid, $id);
        mysqli_stmt_execute($s);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        mysqli_stmt_close($s);

        if ($row) {
            $d = mysqli_prepare($koneksi, 'DELETE FROM rumah_foto WHERE id = ? AND rumah_id = ?');
            mysqli_stmt_bind_param($d, 'ii', $fid, $id);
            mysqli_stmt_execute($d);
            mysqli_stmt_close($d);
            hapusFile($folderFoto, $row['nama_file']);
        }
    }

    // Tambah foto tambahan baru
    simpanTambahan($koneksi, $id, $namaTambahan);

    // Foto utama diganti: hapus foto utama lama
    if ($fotoBaru !== null) {
        hapusFile($folderFoto, $lama['foto']);
    }

    header('Location: rumah_daftar.php?notif=ubah');
    exit;

} catch (Exception $e) {
    foreach ($dicatat as $n) {
        hapusFile($folderFoto, $n);
    }
    header('Location: ' . $balik . 'error=' . urlencode($e->getMessage()));
    exit;
}