document.addEventListener('DOMContentLoaded', function () {
    console.log('booking.js dimuat');

    var API = 'https://www.emsifa.com/api-wilayah-indonesia/api/';

    var overlay = document.getElementById('bkOverlay');
    var form = document.getElementById('bkForm');
    var pesan = document.getElementById('bkPesan');
    var tombolKirim = document.getElementById('bkKirim');

    var selProv = document.getElementById('bkProvinsi');
    var selKab  = document.getElementById('bkKabupaten');
    var selKec  = document.getElementById('bkKecamatan');
    var selKel  = document.getElementById('bkKelurahan');

    if (!overlay || !form || !selProv) {
        console.error('Elemen popup tidak ditemukan. Cek include booking_popup.php');
        return;
    }

    var sudahMuat = false;

    function isiDropdown(select, data, placeholder) {
        select.innerHTML = '<option value="">' + placeholder + '</option>';
        data.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            select.appendChild(opt);
        });
        select.disabled = false;
    }

    function reset(select, placeholder) {
        select.innerHTML = '<option value="">' + placeholder + '</option>';
        select.disabled = true;
    }

    function ambil(url) {
        return fetch(url).then(function (r) { return r.json(); });
    }

    function simpanNama(select, inputId) {
        var teks = select.selectedIndex > 0 ? select.options[select.selectedIndex].text : '';
        document.getElementById(inputId).value = teks;
    }

    function kosongkan(ids) {
        ids.forEach(function (id) { document.getElementById(id).value = ''; });
    }

    function muatProvinsi() {
        if (sudahMuat) return;
        ambil(API + 'provinces.json').then(function (data) {
            isiDropdown(selProv, data, 'Pilih Provinsi');
            sudahMuat = true;
        }).catch(function (err) {
            console.error('Gagal memuat provinsi:', err);
            pesan.className = 'bk-pesan gagal';
            pesan.textContent = 'Data wilayah gagal dimuat. Periksa koneksi internet.';
        });
    }

    selProv.addEventListener('change', function () {
        simpanNama(selProv, 'bkProvinsiNama');
        reset(selKab, 'Pilih Kabupaten/Kota'); reset(selKec, 'Pilih Kecamatan'); reset(selKel, 'Pilih Kelurahan/Desa');
        kosongkan(['bkKabupatenNama', 'bkKecamatanNama', 'bkKelurahanNama']);
        if (!selProv.value) return;
        ambil(API + 'regencies/' + selProv.value + '.json').then(function (d) {
            isiDropdown(selKab, d, 'Pilih Kabupaten/Kota');
        });
    });

    selKab.addEventListener('change', function () {
        simpanNama(selKab, 'bkKabupatenNama');
        reset(selKec, 'Pilih Kecamatan'); reset(selKel, 'Pilih Kelurahan/Desa');
        kosongkan(['bkKecamatanNama', 'bkKelurahanNama']);
        if (!selKab.value) return;
        ambil(API + 'districts/' + selKab.value + '.json').then(function (d) {
            isiDropdown(selKec, d, 'Pilih Kecamatan');
        });
    });

    selKec.addEventListener('change', function () {
        simpanNama(selKec, 'bkKecamatanNama');
        reset(selKel, 'Pilih Kelurahan/Desa');
        kosongkan(['bkKelurahanNama']);
        if (!selKec.value) return;
        ambil(API + 'villages/' + selKec.value + '.json').then(function (d) {
            isiDropdown(selKel, d, 'Pilih Kelurahan/Desa');
        });
    });

    selKel.addEventListener('change', function () {
        simpanNama(selKel, 'bkKelurahanNama');
    });

    function tutup() { overlay.classList.remove('aktif'); }

    // Klik tombol Booking (dipasang di seluruh halaman)
    document.addEventListener('click', function (e) {
        var tombol = e.target.closest('[data-booking]');
        if (!tombol) return;
        e.preventDefault();
        var rumah = tombol.getAttribute('data-rumah') || '';
        document.getElementById('bkRumah').value = rumah;
        document.getElementById('bkRumahLabel').textContent = rumah ? 'Rumah: ' + rumah : '';
        pesan.textContent = '';
        overlay.classList.add('aktif');
        muatProvinsi();
    });

    document.getElementById('bkTutup').addEventListener('click', tutup);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) tutup(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });

    // Kirim form tanpa pindah halaman
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        tombolKirim.disabled = true;
        pesan.className = 'bk-pesan';
        pesan.textContent = 'Mengirim...';

        fetch('booking_simpan.php', { method: 'POST', body: new FormData(form) })
            .then(function (r) { return r.json(); })
            .then(function (hasil) {
                pesan.className = 'bk-pesan ' + (hasil.ok ? 'sukses' : 'gagal');
                pesan.textContent = hasil.pesan;
                if (hasil.ok) {
                    form.reset();
                    reset(selKab, 'Pilih Kabupaten/Kota'); reset(selKec, 'Pilih Kecamatan'); reset(selKel, 'Pilih Kelurahan/Desa');
                    setTimeout(tutup, 2000);
                }
            })
            .catch(function (err) {
                console.error('Gagal kirim:', err);
                pesan.className = 'bk-pesan gagal';
                pesan.textContent = 'Gagal terhubung ke server.';
            })
            .finally(function () { tombolKirim.disabled = false; });
    });
});