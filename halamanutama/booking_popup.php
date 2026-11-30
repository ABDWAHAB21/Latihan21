<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="booking.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="bk-overlay" id="bkOverlay">
    <div class="bk-modal">
        <button type="button" class="bk-tutup" id="bkTutup">&times;</button>
        <h2>Form Booking</h2>
        <p id="bkRumahLabel" style="margin:0 0 14px;font-size:14px;color:#666;"></p>

        <form id="bkForm">
            <input type="hidden" name="rumah" id="bkRumah">

            <div class="bk-field">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>
            <div class="bk-field">
                <label>No. Telepon</label>
                <input type="tel" name="no_telepon" required placeholder="08xxxxxxxxxx">
            </div>

            <div class="bk-field">
                <label>Provinsi</label>
                <select id="bkProvinsi" required><option value="">Pilih Provinsi</option></select>
                <input type="hidden" name="provinsi_nama" id="bkProvinsiNama">
            </div>
            <div class="bk-field">
                <label>Kabupaten/Kota</label>
                <select id="bkKabupaten" required disabled><option value="">Pilih Kabupaten/Kota</option></select>
                <input type="hidden" name="kabupaten_nama" id="bkKabupatenNama">
            </div>
            <div class="bk-field">
                <label>Kecamatan</label>
                <select id="bkKecamatan" required disabled><option value="">Pilih Kecamatan</option></select>
                <input type="hidden" name="kecamatan_nama" id="bkKecamatanNama">
            </div>
            <div class="bk-field">
                <label>Kelurahan/Desa</label>
                <select id="bkKelurahan" required disabled><option value="">Pilih Kelurahan/Desa</option></select>
                <input type="hidden" name="kelurahan_nama" id="bkKelurahanNama">
            </div>

            <button type="submit" class="bk-kirim" id="bkKirim">Kirim Booking</button>
            <div class="bk-pesan" id="bkPesan"></div>
        </form>
    </div>
</div>
    
</body>
</html>
