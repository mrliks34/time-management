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

            <div class="col-lg-4">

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
                            <h5 class="fw-bold mb-1">Minggu Ini</h5>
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
                            <input type="text" id="inputSearch" class="form-control rounded-pill bg-light border-0" placeholder="🔍 Cari tugas kuliah...">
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

                <h5 class="fw-bold mb-3 ps-2">Daftar Tugas (<span id="countTask"><?= count($tugas) ?></span>)</h5>

                <div id="taskListArea">
                    <?php if (empty($tugas)): ?>
                        <div class="text-center py-5 text-muted">Tidak ada tugas aktif.</div>
                    <?php else: ?>
                        <?php foreach ($tugas as $t): ?>
                            <?php
                            // Tentukan Warna Badge
                            $badgeColor = ($t['jenis'] == 'API') ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';
                            $waktu = date('d M, H:i', strtotime($t['waktu']));
                            ?>

                            <div class="task-card d-flex align-items-center task-item"
                                data-judul="<?= strtolower($t['judul']) ?>"
                                data-matkul="<?= strtolower($t['matkul']) ?>"
                                data-jenis="<?= $t['jenis'] ?>">

                                <div class="me-3">
                                    <input class="form-check-input task-checkbox" type="checkbox" onchange="updateChart(this)" <?= $t['is_done'] ? 'checked' : '' ?>>
                                </div>

                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1 text-dark"><?= $t['judul'] ?></h6>
                                    <small class="text-muted fw-bold"><i class="fas fa-book me-1"></i> <?= $t['matkul'] ?></small>
                                </div>

                                <div class="text-end ms-2 d-flex align-items-center gap-2">
                                    <span class="badge <?= $badgeColor ?> rounded-pill"><?= $waktu ?></span>

                                    <?php if ($t['jenis'] == 'MANUAL'): ?>
                                        <?php if ($t['file_bukti']): ?>
                                            <a href="<?= $t['file_bukti'] ?>" target="_blank" class="text-info"><i class="fas fa-image"></i></a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('aktivitas/edit/' . $t['id']) ?>" class="text-warning"><i class="fas fa-pen"></i></a>
                                        <a href="<?= base_url('aktivitas/delete/' . $t['id']) ?>" class="text-danger" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div id="noResult" class="text-center py-5 text-muted" style="display: none;">
                    <i class="fas fa-search mb-2 fs-3"></i><br>Tugas tidak ditemukan.
                </div>

            </div>
        </div>
    </div>

    <script>
        // 1. Logic Filter & Search
        const inputSearch = document.getElementById('inputSearch');
        const inputFilter = document.getElementById('inputFilter');
        const taskItems = document.querySelectorAll('.task-item');
        const countTask = document.getElementById('countTask');
        const noResult = document.getElementById('noResult');

        function filterTasks() {
            const keyword = inputSearch.value.toLowerCase();
            const category = inputFilter.value; // ALL, API, atau MANUAL
            let visibleCount = 0;

            taskItems.forEach(item => {
                const judul = item.getAttribute('data-judul');
                const matkul = item.getAttribute('data-matkul');
                const jenis = item.getAttribute('data-jenis');

                // Cek Pencarian (Judul Tugas / Nama Kegiatan / Mata Kuliah)
                const matchSearch = (judul.includes(keyword) || matkul.includes(keyword));
                // Cek Kategori
                const matchFilter = (category === 'ALL' || category === jenis);

                if (matchSearch && matchFilter) {
                    // CARA BENAR MEMUNCULKAN (Pake d-flex lagi biar rapi)
                    item.classList.remove('d-none');
                    item.classList.add('d-flex');
                    visibleCount++;
                } else {
                    // CARA BENAR MENYEMBUNYIKAN (Hapus d-flex, tambah d-none)
                    item.classList.remove('d-flex');
                    item.classList.add('d-none');
                }
            });

            // Update Counter
            if (countTask) countTask.innerText = visibleCount;

            // Show/Hide No Result
            if (noResult) {
                if (visibleCount === 0) {
                    noResult.style.display = 'block';
                } else {
                    noResult.style.display = 'none';
                }
            }
        }

        // Pasang Event Listener
        if (inputSearch) inputSearch.addEventListener('keyup', filterTasks);
        if (inputFilter) inputFilter.addEventListener('change', filterTasks);

        // 2. Logic Chart Doughnut
        function updateChart(checkbox) {
            const card = checkbox.closest('.task-card');
            if (checkbox.checked) card.classList.add('completed');
            else card.classList.remove('completed');

            const total = document.querySelectorAll('.task-checkbox').length;
            const checked = document.querySelectorAll('.task-checkbox:checked').length;
            const percent = total > 0 ? Math.round((checked / total) * 100) : 0;

            const textElement = document.getElementById('progressText');
            const circleElement = document.getElementById('progressCircle');

            if (textElement) textElement.innerText = percent + "%";
            if (circleElement) circleElement.setAttribute('stroke-dasharray', percent + ", 100");
        }
    </script>

</body>

</html>