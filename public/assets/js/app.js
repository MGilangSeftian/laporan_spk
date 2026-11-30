
document.addEventListener('DOMContentLoaded', function () {

    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const appWrapper = document.getElementById('appWrapper');

    if (sidebarToggle && appWrapper) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                appWrapper.classList.toggle('sidebar-open');
            } else {
                appWrapper.classList.toggle('sidebar-collapsed');
            }
        });
    }

    // Password Toggle untuk Login dan Register
    const passwordButtons = document.querySelectorAll('.toggle-password');

    passwordButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = button.dataset.target || 'password';
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            // Mengganti ikon mata
            button.innerHTML = isPassword
                ? `
                    <svg width="20" height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5
                        c6.5 0 10 7 10 7a13 13 0 0 1-3 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12
                        s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                `
                : `
                    <svg width="20" height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;

            button.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Lihat password'
            );

        });

    });

        // Format Harga Satuan otomatis menggunakan titik
    document.querySelectorAll('.format-rupiah').forEach(function (input) {

        input.addEventListener('input', function () {

            let angka = this.value.replace(/\D/g, '');

            this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        });

    });

    // Hapus titik sebelum data dikirim ke server
    document.querySelectorAll('form').forEach(function (form) {

        form.addEventListener('submit', function () {

            form.querySelectorAll('.format-rupiah').forEach(function (input) {
                input.value = input.value.replace(/\./g, '');
            });

        });

    });
        // Tampilkan notifikasi popup (toast)
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('.notif-toast').forEach(function (el) {
            bootstrap.Toast.getOrCreateInstance(el).show();
        });
    }

    // Membuka kembali modal Tambah jika validasi gagal
    if (window.validasiSPKGagal) {
        const modalElement = document.getElementById('modalTambahSPK');

        if (modalElement && typeof bootstrap !== 'undefined') {
            const modalTambah = bootstrap.Modal.getOrCreateInstance(modalElement);
            modalTambah.show();
        }
    }

    // Membuka kembali modal Edit jika validasi gagal
    if (window.editSPKGagal) {
        const modalElement = document.getElementById(
            'modalEditSPK' + window.editSPKGagal
        );

        if (modalElement && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    }


        // Search + jumlah data per halaman + pagination Laporan SPK
    const searchInput = document.getElementById('searchSPK');
    const perPageSelect = document.getElementById('perPageSPK');

    if (searchInput && perPageSelect) {
        let searchTimer = null;
        const halamanAktif = {}; // halaman aktif per tab

        function buatPagination(pane, totalHalaman, aktif) {
            const ul = pane.querySelector('.daftar-halaman');
            ul.innerHTML = '';
            if (totalHalaman <= 1) return;

            function tambah(label, hal, disabled, active) {
                const li = document.createElement('li');
                li.className = 'page-item'
                    + (disabled ? ' disabled' : '')
                    + (active ? ' active' : '');

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-link';
                btn.textContent = label;
                btn.addEventListener('click', function () {
                    halamanAktif[pane.id] = hal;
                    renderPane(pane);
                });

                li.appendChild(btn);
                ul.appendChild(li);
            }

            tambah('«', aktif - 1, aktif === 1, false);

            const awal = Math.max(1, aktif - 2);
            const akhir = Math.min(totalHalaman, aktif + 2);
            for (let i = awal; i <= akhir; i++) {
                tambah(i, i, false, i === aktif);
            }

            tambah('»', aktif + 1, aktif === totalHalaman, false);
        }

        function renderPane(pane) {
            const q = searchInput.value.trim().toLowerCase();
            const perPage = parseInt(perPageSelect.value, 10);
            const cocok = [];

            // 1. Saring berdasarkan kata kunci
            pane.querySelectorAll('.row-ringkasan').forEach(function (ringkasan) {
                const detail = document.querySelector(ringkasan.dataset.bsTarget);
                const cocokGrup = q === '' || ringkasan.dataset.cari.includes(q);

                let adaItemCocok = false;
                detail.querySelectorAll('.item-detail').forEach(function (item) {
                    const ok = cocokGrup || item.textContent.toLowerCase().includes(q);
                    item.style.display = ok ? '' : 'none';
                    if (ok) adaItemCocok = true;
                });

                if (cocokGrup || adaItemCocok) {
                    cocok.push({ ringkasan: ringkasan, detail: detail });
                } else {
                    ringkasan.style.display = 'none';
                    detail.style.display = 'none';
                }
            });

            // 2. Hitung halaman
            const total = cocok.length;
            const totalHalaman = Math.max(1, Math.ceil(total / perPage));
            let halaman = halamanAktif[pane.id] || 1;
            if (halaman > totalHalaman) halaman = totalHalaman;
            halamanAktif[pane.id] = halaman;

            const mulai = (halaman - 1) * perPage;
            const akhir = Math.min(mulai + perPage, total);

            // 3. Tampilkan hanya data di halaman aktif
            cocok.forEach(function (g, i) {
                const dihalaman = i >= mulai && i < akhir;
                g.ringkasan.style.display = dihalaman ? '' : 'none';
                g.detail.style.display = dihalaman ? '' : 'none';

                if (dihalaman) {
                    g.ringkasan.querySelector('td').textContent = i + 1;
                }

                const collapse = bootstrap.Collapse.getOrCreateInstance(g.detail, { toggle: false });
                if (dihalaman && q !== '') collapse.show();
                else collapse.hide();
            });

            // 4. Info, pesan kosong, dan tombol halaman
            const info = pane.querySelector('.info-halaman');
            info.textContent = total === 0
                ? 'Tidak ada data'
                : 'Menampilkan ' + (mulai + 1) + '-' + akhir + ' dari ' + total + ' data';

            const kosong = pane.querySelector('.row-kosong');
            if (kosong) kosong.classList.toggle('d-none', total > 0 || q === '');

            buatPagination(pane, totalHalaman, halaman);
        }

        function renderSemua(resetHalaman) {
            document.querySelectorAll('.tab-pane').forEach(function (pane) {
                if (resetHalaman) halamanAktif[pane.id] = 1;
                renderPane(pane);
            });
        }

        // Search: jalan 400 ms setelah berhenti mengetik
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () { renderSemua(true); }, 400);
        });

        // Ganti jumlah data per halaman
        perPageSelect.addEventListener('change', function () {
            renderSemua(true);
        });

        // Tampilan awal
        renderSemua(true);
    }

        // Peringatan jika total nama melebihi batas saat Tambah Laporan SPK
    const formTambah = document.querySelector('#modalTambahSPK form');
    const overlayBatas = document.getElementById('konfirmasiBatasSPK');

    if (formTambah && overlayBatas && typeof window.totalPerNama !== 'undefined') {
        let sudahKonfirmasi = false;

        const rupiah = function (angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        };

        // Capture + stopImmediatePropagation supaya titik di harga tidak ikut terhapus saat dibatalkan
        formTambah.addEventListener('submit', function (e) {
            if (sudahKonfirmasi) return;

            const namaAsli = formTambah.querySelector('[name="nama"]').value.trim();
            const volume = parseFloat(formTambah.querySelector('[name="volume"]').value) || 0;
            const harga = parseFloat(
                formTambah.querySelector('[name="harga_satuan"]').value.replace(/\D/g, '')
            ) || 0;

            if (namaAsli === '') return; // biar divalidasi server

            const sekarang = window.totalPerNama[namaAsli.toLowerCase()] || 0;
            const baru = sekarang + (volume * harga);

            if (baru > window.batasSPK) {
                e.preventDefault();
                e.stopImmediatePropagation();

                document.getElementById('konfNama').textContent = namaAsli;
                document.getElementById('konfSekarang').textContent = rupiah(sekarang);
                document.getElementById('konfBaru').textContent = rupiah(baru);
                document.getElementById('konfBatas').textContent = rupiah(window.batasSPK);

                overlayBatas.style.display = 'flex';
            }
        }, true);

        document.getElementById('konfBatal').addEventListener('click', function () {
            overlayBatas.style.display = 'none';
        });

        document.getElementById('konfYa').addEventListener('click', function () {
            sudahKonfirmasi = true;
            overlayBatas.style.display = 'none';
            formTambah.requestSubmit();
        });

        // Pastikan popup tertutup kalau modal Tambah ditutup
        document.getElementById('modalTambahSPK').addEventListener('hidden.bs.modal', function () {
            overlayBatas.style.display = 'none';
            sudahKonfirmasi = false;
        });
    }

        // Tutup sidebar di HP 
    document.addEventListener('click', function (e) {
        if (
            window.innerWidth <= 768 &&
            appWrapper &&
            appWrapper.classList.contains('sidebar-open') &&
            !e.target.closest('.sidebar') &&
            !e.target.closest('#sidebarToggle')
        ) {
            appWrapper.classList.remove('sidebar-open');
        }
    });


      // Popup loading saat login dan register
    const formAuth = document.querySelector('.login-card form, .register-card form');
    const loadingAuth = document.getElementById('loadingLogin');

    if (formAuth && loadingAuth) {
        const btnAuth = formAuth.querySelector('button[type="submit"]');

        formAuth.addEventListener('submit', function () {
            loadingAuth.classList.add('show');
            if (btnAuth) btnAuth.disabled = true;
        });

        // Tutup popup jika pengguna kembali dengan tombol Back
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                loadingAuth.classList.remove('show');
                if (btnAuth) btnAuth.disabled = false;
            }
        });
    }
});
