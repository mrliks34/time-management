<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Mahasiswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 80px;
        }

        .main-wrapper {
            max-width: 1280px;
            margin: 30px auto;
            padding: 0 15px;
        }

        /* CARD STYLE */
        .card-box {
            background: #fff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            padding: 25px;
        }

        .task-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            border-left: 5px solid #0d6efd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            transition: 0.2s;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .task-card.completed {
            opacity: 0.6;
            background: #f8f9fa;
            border-left-color: #198754;
        }

        .task-scroll-area {
            max-height: 65vh;
            /* Tinggi maksimal 65% layar (kira-kira 6-7 tugas) */
            overflow-y: auto;
            /* Munculin scrollbar kalau tugas kebanyakan */
            padding-right: 5px;
            /* Jarak biar scrollbar gak nempel konten */
        }

        /* Kustomisasi Scrollbar biar Tipis & Ganteng (Chrome/Safari/Edge) */
        .task-scroll-area::-webkit-scrollbar {
            width: 6px;
        }

        .task-scroll-area::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .task-scroll-area::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .task-scroll-area::-webkit-scrollbar-thumb:hover {
            background: #aaa;
        }

        /* Biar Profil Kiri Tetap Nempel pas Scroll (Sticky) */
        .sticky-sidebar {
            position: sticky;
            top: 20px;
            /* Jarak dari atas layar */
        }

        /* FIX DOUGHNUT CHART (Biar Bulat Sempurna) */
        .chart-wrapper {
            width: 100px;
            height: 100px;
            position: relative;
        }

        .circular-chart {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            max-height: 250px;
        }

        .circle-bg {
            fill: none;
            stroke: rgba(255, 255, 255, 0.2);
            stroke-width: 2.8;
        }

        .circle {
            fill: none;
            stroke-width: 2.8;
            stroke-linecap: round;
            transition: stroke-dasharray 0.6s ease;
            stroke: #fff;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .main-wrapper {
                margin-top: 10px;
            }

            .col-lg-4 {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="main-wrapper">
        <div class="row g-4">

            <div class="col-lg-4 sticky-sidebar">

                <div class="card-box text-center mb-4">
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="rounded-circle border mb-3" width="100" height="100" style="object-fit: cover;">
                    <h5 class="fw-bold mb-1"><?= $cv['nama'] ?></h5>
                    <p class="text-muted small mb-3"><?= $cv['nim'] ?> • Mahasiswa UYM</p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('profil/edit') ?>" class="btn btn-outline-primary rounded-pill btn-sm">Edit Profil</a>
                        <a href="<?= base_url('cv/tampil/' . $cv['nim']) ?>" class="btn btn-primary rounded-pill btn-sm">Lihat CV Saya</a>
                        <a href="<?= base_url('auth/logout') ?>" class="btn btn-light text-danger rounded-pill btn-sm">Logout</a>
                    </div>
                </div>

                <div class="card-box text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1">Bulan Ini</h5>
                            <small class="text-white-50">Tugas Selesai</small>
                            <h2 class="mt-2 mb-0" id="progressText"><?= $stats['persen'] ?>%</h2>
                        </div>

                        <div class="chart-wrapper">
                            <svg viewBox="0 0 36 36" class="circular-chart">
                                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path id="progressCircle" class="circle" stroke-dasharray="<?= $stats['persen'] ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-8">

                <div class="card-box mb-4 py-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" id="inputSearch" class="form-control rounded-pill bg-light border-0"
                                placeholder="🔍 Cari tugas kuliah..." value="">
                        </div>
                        <div class="col-md-3">
                            <select id="inputFilter" class="form-select rounded-pill bg-light border-0">
                                <option value="ALL">Semua Tipe</option>
                                <option value="API">Tugas Kuliah</option>
                                <option value="MANUAL">Kegiatan Pribadi</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('aktivitas/create') ?>" class="btn btn-primary w-100 rounded-pill fw-bold">
                                <i class="fas fa-plus"></i> Baru
                            </a>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 ps-2">
                    <h5 class="fw-bold mb-0">Daftar Tugas</h5>
                    <span class="badge bg-light text-secondary border">
                        Halaman <?= $pager['current'] ?> dari <?= $pager['total'] > 0 ? $pager['total'] : 1 ?>
                    </span>
                </div>

                <div id="taskListArea">
                    <?php if (empty($tugas)): ?>
                        <div class="text-center py-5 text-muted">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="mb-3 opacity-25">
                            <br>Tidak ada tugas aktif.
                        </div>
                    <?php else: ?>
                        <?php
                        $sekarang = time();
                        ?>
                        <?php foreach ($tugas as $t): ?>
                            <?php
                            $badgeColor = ($t['jenis'] == 'API') ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';
                            $waktu = date('d M, H:i', strtotime($t['waktu']));

                            // Cek apakah tugas ini masuk hitungan chart? (Deadline < 7 hari)
                            $isWeekly = (($t['timestamp'] - $sekarang) > 0 && ($t['timestamp'] - $sekarang) <= 604800);
                            ?>

                            <div class="task-card d-flex align-items-center task-item mb-3"
                                data-weekly="true"
                                data-id="<?= $t['id'] ?>"
                                data-jenis="<?= $t['jenis'] ?>">

                                <div class="me-3">
                                    <input class="form-check-input task-checkbox" type="checkbox" onchange="updateChartClient(this)" <?= $t['is_done'] ? 'checked' : '' ?>>
                                </div>

                                <div class="flex-grow-1" style="min-width: 0;">
                                    <h6 class="fw-bold mb-1 text-dark text-truncate"><?= $t['judul'] ?></h6>
                                    <small class="text-muted fw-bold text-truncate d-block"><i class="fas fa-book me-1"></i> <?= $t['matkul'] ?></small>
                                </div>

                                <div class="text-end ms-2 d-flex align-items-center gap-2">
                                    <span class="badge <?= $badgeColor ?> rounded-pill small px-2"><?= $waktu ?></span>

                                    <?php if ($t['jenis'] == 'MANUAL'): ?>
                                        <?php if ($t['file_bukti']): ?>
                                            <a href="<?= $t['file_bukti'] ?>" target="_blank" class="text-info btn btn-sm btn-light border py-0 px-1"><i class="fas fa-image"></i></a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('aktivitas/edit/' . $t['id']) ?>" class="text-warning btn btn-sm btn-light border py-0 px-1"><i class="fas fa-pen"></i></a>
                                        <a href="<?= base_url('aktivitas/delete/' . $t['id']) ?>" class="text-danger btn btn-sm btn-light border py-0 px-1" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($pager['total'] > 1): ?>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <?php if ($pager['prev']): ?>
                            <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-white border rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-chevron-left me-1"></i> Prev
                            </a>
                        <?php else: ?>
                            <button class="btn btn-light border rounded-pill px-4 text-muted" disabled>Prev</button>
                        <?php endif; ?>

                        <?php if ($pager['next']): ?>
                            <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                Next <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-light border rounded-pill px-4 text-muted" disabled>Next</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div id="noResult" class="text-center py-5 text-muted" style="display: none;">
                    <i class="fas fa-search mb-2 fs-3"></i><br>Tugas tidak ditemukan.
                </div>

            </div>
        </div>
    </div>

    <script>
        // --- VARIABEL GLOBAL ---
        let currentPage = 1;
        let currentSearch = '';
        let currentFilter = 'ALL';

        // Data Chart (Init Awal)
        let totalWeekly = <?= $stats['total_week'] ?>;
        let doneWeekly = <?= $stats['done_week'] ?>;

        // --- 1. FUNGSI UTAMA: LOAD DATA DARI SERVER (AJAX) ---
        async function loadData(page = 1) {
            const search = document.getElementById('inputSearch').value;
            const filter = document.getElementById('inputFilter').value;

            // Tampilkan Loading (Optional)
            document.getElementById('taskListArea').style.opacity = '0.5';

            try {
                // Panggil Controller 'load_data'
                const response = await fetch(`<?= base_url('dashboard/load_data') ?>?page=${page}&search=${search}&filter=${filter}`);
                const data = await response.json();

                // A. Update List Tugas
                renderTaskList(data.tugas);

                // B. Update Tombol Pagination
                renderPagination(data.pager);

                // C. Update Data Chart (Biar sinkron)
                totalWeekly = data.stats.total_week;
                doneWeekly = data.stats.done_week;
                renderChart();

            } catch (error) {
                console.error('Error:', error);
            }

            document.getElementById('taskListArea').style.opacity = '1';
        }

        // --- 2. RENDER HTML TUGAS ---
        function renderTaskList(tugas) {
            const container = document.getElementById('taskListArea');

            if (tugas.length === 0) {
                container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="mb-3 opacity-25">
                    <br>Tugas tidak ditemukan.
                </div>`;
                return;
            }

            let html = '';
            const now = Math.floor(Date.now() / 1000);

            tugas.forEach(t => {
                // Tentukan Badge Color
                const badgeColor = (t.jenis === 'API') ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';

                // Format Tanggal Manual (Simple)
                const dateObj = new Date(t.waktu);
                const dateStr = dateObj.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short'
                    }) + ', ' +
                    dateObj.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                // Cek Weekly
                const timestamp = Math.floor(new Date(t.waktu).getTime() / 1000);
                const isWeekly = ((timestamp - now) > 0 && (timestamp - now) <= 604800);

                // Tombol Aksi Manual
                let actionBtns = '';
                if (t.jenis === 'MANUAL') {
                    actionBtns = `
                    ${t.file_bukti ? `<a href="${t.file_bukti}" target="_blank" class="text-info btn btn-sm btn-light border py-0 px-1"><i class="fas fa-image"></i></a>` : ''}
                    <a href="<?= base_url('aktivitas/edit/') ?>/${t.id}" class="text-warning btn btn-sm btn-light border py-0 px-1"><i class="fas fa-pen"></i></a>
                    <a href="<?= base_url('aktivitas/delete/') ?>/${t.id}" class="text-danger btn btn-sm btn-light border py-0 px-1" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                `;
                }

                html += `
                <div class="task-card d-flex align-items-center task-item mb-3" 
                     data-weekly="${isWeekly}" 
                     data-id="${t.id}" 
                     data-jenis="${t.jenis}">
                     
                    <div class="me-3">
                        <input class="form-check-input task-checkbox" type="checkbox" onchange="updateChartClient(this)" ${t.is_done ? 'checked' : ''}>
                    </div>
                    <div class="flex-grow-1" style="min-width: 0;">
                        <h6 class="fw-bold mb-1 text-dark text-truncate">${t.judul}</h6>
                        <small class="text-muted fw-bold text-truncate d-block"><i class="fas fa-book me-1"></i> ${t.matkul}</small>
                    </div>
                    <div class="text-end ms-2 d-flex align-items-center gap-2">
                        <span class="badge ${badgeColor} rounded-pill small px-2">${dateStr}</span>
                        ${actionBtns}
                    </div>
                </div>
            `;
            });

            container.innerHTML = html;
        }

        // --- 3. RENDER PAGINATION ---
        function renderPagination(pager) {
            // Kita update href tombol Next/Prev yang sudah ada di HTML
            // (Pastikan kamu punya div pagination kosong atau update manual)
            // Cara simpel: Kita ganti HTML container pagination

            // Hapus elemen pagination lama (kalau ada)
            const oldPag = document.getElementById('paginationWrapper');
            if (oldPag) oldPag.remove();

            if (pager.total > 1) {
                const container = document.getElementById('taskListArea');
                const pagHTML = `
                <div id="paginationWrapper" class="d-flex justify-content-center gap-2 mt-4">
                    <button class="btn btn-white border rounded-pill px-4 fw-bold shadow-sm" 
                            onclick="loadData(${pager.prev})" ${!pager.prev ? 'disabled' : ''}>
                        <i class="fas fa-chevron-left me-1"></i> Prev
                    </button>
                    <span class="btn btn-light border rounded-pill px-3">Halaman ${pager.current} / ${pager.total}</span>
                    <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" 
                            onclick="loadData(${pager.next})" ${!pager.next ? 'disabled' : ''}>
                        Next <i class="fas fa-chevron-right ms-1"></i>
                    </button>
                </div>
            `;
                container.insertAdjacentHTML('afterend', pagHTML);
            }
        }

        // --- 4. CHART & EVENT LISTENERS ---
        function renderChart() {
            let percent = 0;
            if (totalWeekly > 0) percent = Math.round((doneWeekly / totalWeekly) * 100);

            document.getElementById('progressText').innerText = percent + "%";
            document.getElementById('progressCircle').setAttribute('stroke-dasharray', percent + ", 100");
        }

        // --- UPDATE: FUNGSI CHECKLIST DENGAN AUTO-SAVE ---
        async function updateChartClient(checkbox) {
            const taskItem = checkbox.closest('.task-item');
            const card = checkbox.closest('.task-card');

            // Ambil ID dan Jenis Tugas dari attribute data (Perlu update HTML dikit nanti)
            // Kita ambil ID dari tombol delete/edit terdekat kalau belum ada di attribute
            // TAPI CARA PALING AMAN: Kita taruh ID di HTML renderTaskList

            // Cek Logic Visual Dulu (Biar cepet responsif)
            const isWeeklyTask = taskItem.getAttribute('data-weekly') === 'true';

            if (checkbox.checked) {
                card.style.opacity = '0.5';
                if (isWeeklyTask) doneWeekly++;
            } else {
                card.style.opacity = '1';
                if (isWeeklyTask) doneWeekly--;
            }

            // Fix Bug Minus
            if (doneWeekly < 0) doneWeekly = 0;
            if (doneWeekly > totalWeekly) doneWeekly = totalWeekly;

            renderChart(); // Update Chart Visual

            // --- PROSES SIMPAN KE DATABASE (AUTO SAVE) ---
            // Kita ambil ID tugas dari attribute data-id yang akan kita pasang
            const idTugas = taskItem.getAttribute('data-id');
            const jenisTugas = taskItem.getAttribute('data-jenis'); // API atau MANUAL

            // Cuma simpan kalau ini Tugas Manual (Database)
            if (jenisTugas === 'MANUAL' && idTugas) {
                try {
                    // Kirim request ke server
                    await fetch(`<?= base_url('aktivitas/toggle/') ?>/${idTugas}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    });
                    console.log('Status tersimpan!');
                } catch (error) {
                    console.error('Gagal menyimpan status:', error);
                    alert('Gagal menyimpan status koneksi error.');
                }
            }
        }

        // Event Listener buat Search & Filter
        document.getElementById('inputSearch').addEventListener('keyup', () => loadData(1));
        document.getElementById('inputFilter').addEventListener('change', () => loadData(1));

        // Init Chart Awal
        renderChart();
    </script>

</body>

</html>