// JavaScript untuk sisi visitor dan admin
document.addEventListener('DOMContentLoaded', function () {

    // 1. Menu navigasi untuk layar kecil
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.getElementById('nav-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var buka = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    }

    // 2. Konfirmasi sebelum menghapus (form dengan atribut data-confirm)
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // 3. Pratinjau gambar yang dipilih + cek ukuran/format sebelum dikirim
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
        var img = document.querySelector(input.getAttribute('data-preview'));
        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file) { if (img) img.hidden = true; return; }
            var okTipe = ['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) !== -1;
            if (!okTipe || file.size > 2 * 1024 * 1024) {
                alert('Gambar harus JPG/PNG/WEBP dan maksimal 2 MB.');
                input.value = '';
                if (img) img.hidden = true;
                return;
            }
            if (img) { img.src = URL.createObjectURL(file); img.hidden = false; }
        });
    });

    // 4. Validasi sederhana di sisi browser untuk form admin (validasi utama tetap di server)
    document.querySelectorAll('form.form-card').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var kosong = Array.prototype.some.call(form.querySelectorAll('[required]'), function (el) {
                return el.value.trim() === '';
            });
            if (kosong) {
                e.preventDefault();
                alert('Mohon lengkapi semua kolom yang wajib diisi.');
            }
        });
    });

    // 5. Lightbox galeri
    document.querySelectorAll('.gallery img').forEach(function (img) {
        img.addEventListener('click', function () {
            var box = document.createElement('div');
            box.className = 'lightbox';
            box.setAttribute('role', 'dialog');
            var besar = document.createElement('img');
            besar.src = img.src;
            besar.alt = img.alt;
            var cap = document.createElement('p');
            cap.textContent = img.alt;
            box.appendChild(besar);
            box.appendChild(cap);
            var tutup = function () { box.remove(); document.removeEventListener('keydown', esc); };
            var esc = function (e) { if (e.key === 'Escape') tutup(); };
            box.addEventListener('click', tutup);
            document.addEventListener('keydown', esc);
            document.body.appendChild(box);
        });
    });
});
