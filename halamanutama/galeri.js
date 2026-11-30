(function () {
    var BASE = 'asset/rumah/';
    var DATA = window.DATA_RUMAH || {};

    // ===== 1. Galeri di tiap card: panah dan titik =====
    document.querySelectorAll('.card[data-id]').forEach(function (card) {
        var d = DATA[card.getAttribute('data-id')];
        if (!d) return;

        var fotos  = d.foto;
        var img    = card.querySelector('.card__gambar img');
        var kiri   = card.querySelector('.panah--kiri');
        var kanan  = card.querySelector('.panah--kanan');
        var titik  = card.querySelector('.titik');
        var posisi = 0;

        // Satu foto saja: sembunyikan panah dan titik
        if (fotos.length < 2) {
            if (kiri)  kiri.style.display  = 'none';
            if (kanan) kanan.style.display = 'none';
            if (titik) titik.style.display = 'none';
            return;
        }

        var dots = [];
        titik.innerHTML = '';
        fotos.forEach(function (_, i) {
            var s = document.createElement('span');
            s.addEventListener('click', function () { tampil(i); });
            titik.appendChild(s);
            dots.push(s);
        });

        function tampil(i) {
            posisi = (i + fotos.length) % fotos.length;
            img.src = BASE + fotos[posisi];
            dots.forEach(function (s, n) { s.classList.toggle('aktif', n === posisi); });
        }

        kiri.addEventListener('click',  function () { tampil(posisi - 1); });
        kanan.addEventListener('click', function () { tampil(posisi + 1); });
        tampil(0);
    });

    // ===== 2. Popup Detail Unit =====
    var overlay = document.getElementById('dtOverlay');
    if (!overlay) return;

    var elFoto   = document.getElementById('dtFoto');
    var elThumbs = document.getElementById('dtThumbs');
    var elNama   = document.getElementById('dtNama');
    var elHarga  = document.getElementById('dtHarga');
    var elSpek   = document.getElementById('dtSpek');
    var elDesk   = document.getElementById('dtDeskripsi');
    var elBook   = document.getElementById('dtBooking');

    function tutup() { overlay.classList.remove('aktif'); }

    function pilihFoto(nama, thumb) {
        elFoto.src = BASE + nama;
        elThumbs.querySelectorAll('img').forEach(function (t) { t.classList.remove('aktif'); });
        if (thumb) thumb.classList.add('aktif');
    }

    document.addEventListener('click', function (e) {
        var tombol = e.target.closest('[data-detail]');
        if (!tombol) return;
        e.preventDefault();

        var d = DATA[tombol.getAttribute('data-detail')];
        if (!d) return;

        elNama.textContent  = d.nama;
        elHarga.textContent = d.harga;
        elDesk.textContent  = d.deskripsi && d.deskripsi !== '' ? d.deskripsi : 'Belum ada deskripsi untuk unit ini.';
        elBook.setAttribute('data-rumah', d.nama);

        elSpek.innerHTML = '';
        [
            'Kamar tidur: ' + d.kt,
            'Kamar mandi: ' + d.km,
            'Luas tanah: ' + d.lt + ' m²',
            'Luas bangunan: ' + d.lb + ' m²'
        ].forEach(function (teks) {
            var li = document.createElement('li');
            li.textContent = teks;
            elSpek.appendChild(li);
        });

        elThumbs.innerHTML = '';
        d.foto.forEach(function (nama, i) {
            var t = document.createElement('img');
            t.src = BASE + nama;
            t.alt = d.nama;
            t.addEventListener('click', function () { pilihFoto(nama, t); });
            elThumbs.appendChild(t);
            if (i === 0) pilihFoto(nama, t);
        });
        elThumbs.style.display = d.foto.length > 1 ? 'flex' : 'none';

        overlay.classList.add('aktif');
    });

    // Klik Booking di dalam detail: tutup detail, form booking dibuka oleh booking.js
    elBook.addEventListener('click', tutup);

    document.getElementById('dtTutup').addEventListener('click', tutup);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) tutup(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
})();