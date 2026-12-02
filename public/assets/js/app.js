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

    // Membuka kembali modal Tambah jika validasi tambah gagal
    if (window.validasiSPKGagal && !window.editSPKGagal) {
        const modalElement = document.getElementById('modalTambahSPK');

        if (modalElement && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    }

    // Membuka kembali modal Edit jika validasi edit gagal
    if (window.editSPKGagal && typeof bootstrap !== 'undefined') {
        const modalElement = document.getElementById(
            'modalEditSPK' + window.editSPKGagal
        );

        if (modalElement) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    }

    // Kosongkan form saat modal Tambah / Edit ditutup
    function bersihkanValidasi(form) {
        form.querySelectorAll('.is-invalid').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    // Modal Tambah: semua isian dikosongkan
    const modalTambahSPK = document.getElementById('modalTambahSPK');

    if (modalTambahSPK) {
        modalTambahSPK.addEventListener('hidden.bs.modal', function () {
            const form = modalTambahSPK.querySelector('form');

            form.querySelectorAll('input:not([type="hidden"]), select').forEach(function (el) {
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else {
                    el.value = '';
                }
            });

            bersihkanValidasi(form);
        });
    }

    // Modal Edit: isian dikembalikan ke data semula
    document.querySelectorAll('[id^="modalEditSPK"]').forEach(function (modal) {
        modal.addEventListener('hidden.bs.modal', function () {
            const form = modal.querySelector('form');

            form.reset();
            bersihkanValidasi(form);
        });
    });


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


    // Search + jumlah data per halaman + pagination Master Petugas
    const searchMaster = document.getElementById('searchMaster');
    const perPageMaster = document.getElementById('perPageMaster');

    if (searchMaster && perPageMaster) {
        const barisMaster = Array.from(document.querySelectorAll('#tabelMaster .baris-master'));
        const infoMaster = document.getElementById('infoMaster');
        const daftarHalamanMaster = document.getElementById('daftarHalamanMaster');
        const kosongMaster = document.getElementById('kosongMaster');

        let halamanMaster = 1;
        let timerMaster = null;

        const buatHalamanMaster = function (totalHalaman) {
            daftarHalamanMaster.innerHTML = '';
            if (totalHalaman <= 1) return;

            const tambah = function (label, hal, disabled, active) {
                const li = document.createElement('li');
                li.className = 'page-item'
                    + (disabled ? ' disabled' : '')
                    + (active ? ' active' : '');

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-link';
                btn.textContent = label;
                btn.addEventListener('click', function () {
                    halamanMaster = hal;
                    renderMaster();
                });

                li.appendChild(btn);
                daftarHalamanMaster.appendChild(li);
            };

            tambah('«', halamanMaster - 1, halamanMaster === 1, false);

            const awal = Math.max(1, halamanMaster - 2);
            const akhir = Math.min(totalHalaman, halamanMaster + 2);
            for (let i = awal; i <= akhir; i++) {
                tambah(i, i, false, i === halamanMaster);
            }

            tambah('»', halamanMaster + 1, halamanMaster === totalHalaman, false);
        };

        const renderMaster = function () {
            const q = searchMaster.value.trim().toLowerCase();
            const perPage = parseInt(perPageMaster.value, 10);

            const cocok = barisMaster.filter(function (r) {
                return q === '' || r.dataset.cari.includes(q);
            });

            const total = cocok.length;
            const totalHalaman = Math.max(1, Math.ceil(total / perPage));
            if (halamanMaster > totalHalaman) halamanMaster = totalHalaman;

            const mulai = (halamanMaster - 1) * perPage;
            const akhir = Math.min(mulai + perPage, total);

            // Sembunyikan semua, lalu tampilkan hanya baris di halaman aktif
            barisMaster.forEach(function (r) { r.style.display = 'none'; });

            cocok.slice(mulai, akhir).forEach(function (r, i) {
                r.style.display = '';
                r.querySelector('.no-master').textContent = mulai + i + 1;
            });

            // Info dan pesan kosong
            if (barisMaster.length === 0) {
                infoMaster.textContent = '';
            } else if (total === 0) {
                infoMaster.textContent = 'Tidak ada data';
            } else {
                infoMaster.textContent =
                    'Menampilkan ' + (mulai + 1) + '-' + akhir + ' dari ' + total + ' data';
            }

            kosongMaster.classList.toggle('d-none', total > 0 || barisMaster.length === 0);

            buatHalamanMaster(totalHalaman);
        };

        // Search: jalan 400 ms setelah berhenti mengetik
        searchMaster.addEventListener('input', function () {
            clearTimeout(timerMaster);
            timerMaster = setTimeout(function () {
                halamanMaster = 1;
                renderMaster();
            }, 400);
        });

        // Ganti jumlah data per halaman
        perPageMaster.addEventListener('change', function () {
            halamanMaster = 1;
            renderMaster();
        });

        // Tampilan awal
        renderMaster();
    }

    // Jendela konfirmasi hapus Master Petugas (satu modal dipakai semua baris)
    const modalHapusMaster = document.getElementById('modalHapusMaster');

    if (modalHapusMaster) {
        modalHapusMaster.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;
            if (!tombol) return;

            document.getElementById('formHapusMaster').action = tombol.dataset.url;
            document.getElementById('hapusNama').textContent = tombol.dataset.nama;
            document.getElementById('hapusKecamatan').textContent = tombol.dataset.kecamatan;

            const jumlah = parseInt(tombol.dataset.laporan, 10) || 0;
            document.getElementById('hapusJumlah').textContent = jumlah;
            document.getElementById('hapusPeringatan').classList.toggle('d-none', jumlah === 0);
        });
    }

    // konfirmasi hapus semua Master Petugas
    const inputKonfirmasi = document.getElementById('konfirmasiHapusSemua');
    const tombolHapus = document.getElementById('btnHapusSemua');
    const modalHapus = document.getElementById('modalHapusSemuaMaster');

    if (inputKonfirmasi && tombolHapus) {

        inputKonfirmasi.addEventListener('input', function () {
            tombolHapus.disabled = this.value !== 'HAPUS';
        });

        modalHapus.addEventListener('hidden.bs.modal', function () {
            inputKonfirmasi.value = '';
            tombolHapus.disabled = true;
        });
    }

    const inputFile = document.getElementById('fileExcelSPK');
    const tombolPreview = document.getElementById('btnPreviewSPK');
    const bodyReview = document.getElementById('bodyReviewSPK');

    if (!inputFile || !tombolPreview || !bodyReview) {
        return;
    }

    const formatRupiah = (angka) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(angka);
    };

    const escapeHTML = (value) => {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    };

    // Tombol Preview File Excel
    tombolPreview.addEventListener('click', async function () {

        const file = inputFile.files[0];

        if (!file) {
            popupBMAX(
                'warning',
                'File Excel Belum Dipilih!',
                'Silakan pilih file Excel terlebih dahulu sebelum melakukan pemeriksaan.'
            );
            return;
        }

        const formData = new FormData();
        formData.append('file', file);

        formData.append('bulan', document.getElementById('bulanSPK').value);
        formData.append('tahun', document.getElementById('tahunSPK').value);

        tombolPreview.disabled = true;
        tombolPreview.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Memeriksa...';

        try {
            const response = await fetch(
                window.laporanSpkConfig.previewUrl,
                {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                        'Accept': 'application/json'
                    },
                    body: formData
                }
            );

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(
                    hasil.message || 'Gagal membaca file Excel.'
                );
            }

            const data = hasil.data;

            if (!data || data.length === 0) {
                throw new Error('File Excel belum memiliki data.');
            }

            bodyReview.innerHTML = '';

            let jumlahData = 0;

            data.forEach(function (row) {

                if (!row.some(value => String(value ?? '').trim() !== '')) {
                    return;
                }

                jumlahData++;

                const nama = row[0] ?? '';
                const kecamatan = row[1] ?? '';
                const kegiatan = row[2] ?? '';
                const volume = Number(row[3]) || 0;
                const hargaSatuan = Number(row[4]) || 0;
                const satuan = row[5] ?? '';
                const bulan = row[6] ?? '';
                const tahun = row[7] ?? '';

                const total = Number(row[8]) || 0;
                const keterangan = row[9] ?? 'Menunggu validasi';

                const valid = keterangan === 'Valid';

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td class="text-center">${jumlahData}</td>
                    <td>${escapeHTML(nama)}</td>
                    <td>${escapeHTML(kecamatan)}</td>
                    <td>${escapeHTML(kegiatan)}</td>
                    <td class="text-end">${volume.toLocaleString('id-ID')}</td>
                    <td class="text-end">${formatRupiah(hargaSatuan)}</td>
                    <td>${escapeHTML(satuan)}</td>
                    <td>${escapeHTML(bulan)}</td>
                    <td>${escapeHTML(tahun)}</td>
                    <td class="text-end">${formatRupiah(total)}</td>
                    <td>
                        <span class="badge ${valid ? 'bg-success' : 'bg-danger'}">
                            ${escapeHTML(keterangan)}
                        </span>
                    </td>
                `;

                bodyReview.appendChild(tr);
            });

            if (jumlahData === 0) {
                throw new Error('Tidak ditemukan data pada file Excel.');
            }

            const bodyRingkasan = document.getElementById('bodyRingkasanSPK');

            bodyRingkasan.innerHTML = '';

            hasil.ringkasan.forEach(function (item, index) {

                const valid = item.keterangan === 'Valid';

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td class="text-center">${index + 1}</td>
                    <td>${escapeHTML(item.nama)}</td>
                    <td>${escapeHTML(item.kecamatan)}</td>
                    <td class="text-end fw-semibold">
                        ${formatRupiah(item.total_keseluruhan)}
                    </td>
                    <td>
                        <span class="badge ${valid ? 'bg-success' : 'bg-danger'}">
                            ${escapeHTML(item.keterangan)}
                        </span>
                    </td>
                `;

                bodyRingkasan.appendChild(tr);
            });

            const tombolSimpan = document.getElementById('btnSimpanReviewSPK');

            const semuaValid = hasil.ringkasan.length > 0 &&
                hasil.ringkasan.every(function (item) {
                    return item.keterangan === 'Valid';
                });

            tombolSimpan.disabled = !semuaValid;

            popupBMAX(
                'success',
                'Preview Berhasil',
                'File Excel berhasil dibaca. Total ' + jumlahData + ' baris data.'
            );

        } catch (error) {

            popupBMAX('error', 'Preview Gagal', error.message);

            bodyReview.innerHTML = `
                <tr>
                    <td colspan="11" class="text-center text-danger py-4">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;

        } finally {

            tombolPreview.disabled = false;
            tombolPreview.innerHTML =
                '<i class="bi bi-search me-1"></i> Periksa File Excel';
        }
    });

    // Tombol Simpan Data Laporan SPK
    const tombolSimpan = document.getElementById('btnSimpanReviewSPK');

    tombolSimpan.addEventListener('click', async function () {

        const file = inputFile.files[0];

        if (!file) {
            alert('Silakan pilih file Excel terlebih dahulu.');
            return;
        }

        if (tombolSimpan.disabled) {
            return;
        }

        const konfirmasi = await Swal.fire({
            icon: 'question',
            title: 'Simpan Data B-MAX?',
            text: 'Apakah Anda yakin ingin menyimpan seluruh data Laporan B-MAX?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#1769d2',
            cancelButtonColor: '#6c757d'
        });

        if (!konfirmasi.isConfirmed) {
            return;
        }

        if (!konfirmasi) {
            return;
        }

        const formData = new FormData();
        formData.append('file', file);

        formData.append('bulan', document.getElementById('bulanSPK').value);
        formData.append('tahun', document.getElementById('tahunSPK').value);

        tombolSimpan.disabled = true;
        tombolSimpan.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

        try {

            const response = await fetch(
                window.laporanSpkConfig.storeUrl,
                {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                        'Accept': 'application/json'
                    },
                    body: formData
                }
            );

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(
                    hasil.message || 'Gagal menyimpan data.'
                );
            }

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: hasil.message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#1769d2'
            });

            window.location.reload();

            window.location.reload();

        } catch (error) {

            popupBMAX('error', 'Gagal Menyimpan Data', error.message);

            tombolSimpan.disabled = false;
            tombolSimpan.innerHTML =
                '<i class="bi bi-save me-1"></i> Simpan Data';
        }
    });

    // Fungsi notifikasi popup B-MAX
    function popupBMAX(icon, title, text) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#1769d2'
            });
        } else {
            alert(text);
        }
    }

    // warning jika form import master dikirim tanpa file dipilih

    const form = document.getElementById('formImportMaster');
    const fileInput = document.getElementById('fileMaster');

    if (form && fileInput) {
        form.addEventListener('submit', function (e) {

            if (!fileInput.files.length) {
                e.preventDefault();

                popupBMAX(
                    'warning',
                    'File Belum Dipilih!',
                    'Silakan pilih file Excel terlebih dahulu.'
                );
            }

        });
    }

    // warning jika klik periksa file excel laporan spk tanpa memilih file
    const btnPeriksa = document.getElementById('btnPreviewSPK');
    const fileExcel = document.getElementById('fileExcelSPK');

    btnPeriksa.addEventListener('click', function (e) {

        if (!fileExcel.files.length) {
            e.preventDefault();
            e.stopImmediatePropagation();

            Swal.fire({
                icon: 'warning',
                title: 'File Excel Belum Dipilih!',
                text: 'Silakan pilih file Excel terlebih dahulu sebelum melakukan pemeriksaan.',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#0d6efd'
            });

        }

    }, true);

});
