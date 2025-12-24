<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .sticky-sidebar {
            position: sticky;
            top: 20px;
        }

        .chart-wrapper {
            width: 80px;
            height: 80px;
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
                    <img src="<?= session()->get('foto') ?? $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle border mb-3" width="100" height="100" style="object-fit: cover;">
                    <h5 class="fw-bold mb-1"><?= $cv['nama'] ?></h5>
                    <p class="text-muted small mb-3"><?= $cv['nim'] ?> • Mahasiswa UYM</p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('profil/edit') ?>" class="btn btn-outline-primary rounded-pill btn-sm">Edit Profil</a>
                        <a href="<?= base_url('cv/tampil/' . $cv['nim']) ?>" class="btn btn-primary rounded-pill btn-sm">Lihat CV Saya</a>
                        <a href="<?= base_url('auth/logout') ?>" class="btn btn-light text-danger rounded-pill btn-sm">Logout</a>
                    </div>
                </div>

                <div class="card-box mb-4 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold mb-0">Progress</h5>
                            <small class="text-white-50">Semua Tugas</small>
                            <h2 class="mt-1 mb-0" id="progressText"><?= $stats['persen'] ?>%</h2>
                        </div>
                        <div class="chart-wrapper">
                            <svg viewBox="0 0 36 36" class="circular-chart">
                                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path id="progressCircle" class="circle" stroke-dasharray="<?= $stats['persen'] ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                        </div>
                    </div>
                    <div class="border-top border-white border-opacity-25 pt-3">
                        <h6 class="fw-bold mb-2 small"><i class="fas fa-chart-bar me-1"></i> Aktivitas Minggu Ini</h6>
                        <div style="height: 120px;">
                            <canvas id="weeklyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card-box mb-4 py-3">
                    <div class="row g-2">
                        <div class="col-md-5"><input type="text" id="inputSearch" class="form-control rounded-pill bg-light border-0" placeholder="🔍 Cari tugas..." value=""></div>
                        <div class="col-md-2">
                            <select id="inputFilter" class="form-select rounded-pill bg-light border-0">
                                <option value="ALL">Semua</option>
                                <option value="API">Tugas Kuliah</option>
                                <option value="MANUAL">Pribadi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="inputSort" class="form-select rounded-pill bg-light border-0">
                                <option value="terbaru">Terbaru</option>
                                <option value="terlama">Terlama</option>
                                <option value="az">A-Z</option>
                                <option value="za">Z-A</option>
                            </select>
                        </div>
                        <div class="col-md-3"><a href="<?= base_url('aktivitas/create') ?>" class="btn btn-primary w-100 rounded-pill fw-bold"><i class="fas fa-plus"></i> Tambah</a></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 ps-2">
                    <h5 class="fw-bold mb-0">Daftar Aktivitas</h5>
                    <span class="badge bg-light text-secondary border">Halaman <?= $pager['current'] ?> dari <?= $pager['total'] > 0 ? $pager['total'] : 1 ?></span>
                </div>

                <div id="taskListArea">
                    <?php if (empty($tugas)): ?>
                        <div class="text-center py-5 text-muted"><i class="fas fa-search mb-3 opacity-25" style="font-size: 3rem;"></i><br>Tidak ada tugas.</div>
                    <?php else: ?>
                        <?php foreach ($tugas as $t): ?>
                            <?php
                            $badgeColor = ($t['jenis'] == 'API') ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';
                            $waktu = date('d M Y, H:i', strtotime($t['waktu']));
                            $opacity = $t['is_done'] ? '0.5' : '1';
                            $textDecor = $t['is_done'] ? 'text-decoration-line-through text-muted' : 'text-dark';
                            $bgCard = $t['is_done'] ? '#f9f9f9' : '#fff';
                            ?>
                            <div class="task-card d-flex align-items-center task-item mb-3" style="opacity: <?= $opacity ?>; background: <?= $bgCard ?>;" data-id="<?= $t['id'] ?>" data-jenis="<?= $t['jenis'] ?>">
                                <div class="me-3"><input class="form-check-input task-checkbox" type="checkbox" onchange="updateChartClient(this)" <?= $t['is_done'] ? 'checked' : '' ?> <?= $t['jenis'] == 'API' ? 'disabled' : '' ?>></div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <h6 class="fw-bold mb-1 text-truncate <?= $textDecor ?>"><?= $t['judul'] ?></h6>
                                    <small class="text-muted fw-bold text-truncate d-block"><span class="badge <?= $badgeColor ?> me-1" style="font-size: 0.7rem;"><?= $t['jenis'] == 'API' ? 'Kampus' : 'Pribadi' ?></span> <?= $t['matkul'] ?></small>
                                </div>
                                <div class="text-end ms-2 d-flex align-items-center gap-2"><span class="small text-muted fw-bold"><?= $waktu ?></span>
                                    <?php if ($t['jenis'] == 'MANUAL'): ?>
                                        <?php if ($t['file_bukti']): ?><a href="<?= $t['file_bukti'] ?>" target="_blank" class="text-info btn btn-sm btn-light border py-0 px-1"><i class="fas fa-image"></i></a><?php endif; ?>
                                        <a href="<?= base_url('aktivitas/edit/' . $t['id']) ?>" class="text-warning btn btn-sm btn-light border py-0 px-1"><i class="fas fa-pen"></i></a>
                                        <a href="<?= base_url('aktivitas/delete/' . $t['id']) ?>" class="text-danger btn btn-sm btn-light border py-0 px-1" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div id="paginationWrapper">
                    <?php if ($pager['total'] > 1): ?>
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <button class="btn btn-white border rounded-pill px-4 shadow-sm" onclick="loadData(<?= $pager['prev'] ?? 1 ?>)" <?= !$pager['prev'] ? 'disabled' : '' ?>><i class="fas fa-chevron-left"></i> Prev</button>
                            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="loadData(<?= $pager['next'] ?? 1 ?>)" <?= !$pager['next'] ? 'disabled' : '' ?>>Next <i class="fas fa-chevron-right"></i></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        let totalWeekly = <?= $stats['total_week'] ?>;
        let doneWeekly = <?= $stats['done_week'] ?>;

        // INIT BAR CHART
        const ctx = document.getElementById('weeklyChart').getContext('2d');
        let weeklyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Tugas',
                    data: <?= json_encode($dailyStats ?? []) ?>,
                    backgroundColor: 'rgba(255, 255, 255, 0.8)',
                    borderRadius: 4,
                    barThickness: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#fff',
                            font: {
                                size: 9
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        display: false
                    }
                }
            }
        });

        async function loadData(page = 1) {
            const search = document.getElementById('inputSearch').value;
            const filter = document.getElementById('inputFilter').value;
            const sort = document.getElementById('inputSort').value;
            document.getElementById('taskListArea').style.opacity = '0.5';

            try {
                const res = await fetch(`<?= base_url('dashboard/load_data') ?>?page=${page}&search=${search}&filter=${filter}&sort=${sort}`);
                const data = await res.json();

                renderTaskList(data.tugas);
                renderPagination(data.pager);
                totalWeekly = data.stats.total_week;
                doneWeekly = data.stats.done_week;
                renderChart();

                // Update Bar Chart
                weeklyChart.data.datasets[0].data = data.dailyStats;
                weeklyChart.update();

            } catch (e) {
                console.error(e);
            }
            document.getElementById('taskListArea').style.opacity = '1';
        }

        function renderTaskList(tugas) {
            const container = document.getElementById('taskListArea');
            if (tugas.length === 0) {
                container.innerHTML = `<div class="text-center py-5 text-muted"><i class="fas fa-search mb-3 opacity-25" style="font-size: 3rem;"></i><br>Tidak ada tugas.</div>`;
                return;
            }
            let html = '';
            tugas.forEach(t => {
                const badgeColor = (t.jenis === 'API') ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';
                const dateStr = new Date(t.waktu).toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }) + ', ' + new Date(t.waktu).toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                let btns = '';
                if (t.jenis === 'MANUAL') {
                    btns = `${t.file_bukti ? `<a href="${t.file_bukti}" target="_blank" class="text-info btn btn-sm btn-light border py-0 px-1"><i class="fas fa-image"></i></a>` : ''} <a href="<?= base_url('aktivitas/edit/') ?>/${t.id}" class="text-warning btn btn-sm btn-light border py-0 px-1"><i class="fas fa-pen"></i></a> <a href="<?= base_url('aktivitas/delete/') ?>/${t.id}" class="text-danger btn btn-sm btn-light border py-0 px-1" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>`;
                }
                const opacity = t.is_done ? '0.5' : '1';
                const decor = t.is_done ? 'text-decoration-line-through text-muted' : 'text-dark';
                const bg = t.is_done ? '#f9f9f9' : '#fff';
                html += `<div class="task-card d-flex align-items-center task-item mb-3" style="opacity: ${opacity}; background: ${bg};" data-id="${t.id}" data-jenis="${t.jenis}">
                            <div class="me-3"><input class="form-check-input task-checkbox" type="checkbox" onchange="updateChartClient(this)" ${t.is_done ? 'checked' : ''} ${t.jenis === 'API' ? 'disabled' : ''}></div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <h6 class="fw-bold mb-1 text-truncate ${decor}">${t.judul}</h6>
                                <small class="text-muted fw-bold text-truncate d-block"><span class="badge ${badgeColor} me-1" style="font-size: 0.7rem;">${t.jenis === 'API' ? 'Kampus' : 'Pribadi'}</span> ${t.matkul}</small>
                            </div>
                            <div class="text-end ms-2 d-flex align-items-center gap-2"><span class="small text-muted fw-bold">${dateStr}</span>${btns}</div>
                        </div>`;
            });
            container.innerHTML = html;
        }

        function renderPagination(pager) {
            const container = document.getElementById('paginationWrapper');
            if (pager.total > 1) {
                container.innerHTML = `<div class="d-flex justify-content-center gap-2 mt-4"><button class="btn btn-white border rounded-pill px-4 shadow-sm" onclick="loadData(${pager.prev})" ${!pager.prev ? 'disabled' : ''}><i class="fas fa-chevron-left"></i> Prev</button><button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="loadData(${pager.next})" ${!pager.next ? 'disabled' : ''}>Next <i class="fas fa-chevron-right"></i></button></div>`;
            } else {
                container.innerHTML = '';
            }
        }

        function renderChart() {
            let p = 0;
            if (totalWeekly > 0) p = Math.round((doneWeekly / totalWeekly) * 100);
            if (p > 100) p = 100;
            if (p < 0) p = 0;
            document.getElementById('progressText').innerText = p + "%";
            document.getElementById('progressCircle').setAttribute('stroke-dasharray', p + ", 100");
        }

        async function updateChartClient(checkbox) {
            const item = checkbox.closest('.task-item');
            const id = item.getAttribute('data-id');
            const jenis = item.getAttribute('data-jenis');
            if (checkbox.checked) {
                doneWeekly++;
                item.style.opacity = '0.5';
                item.style.background = '#f9f9f9';
                item.querySelector('h6').className = 'fw-bold mb-1 text-truncate text-decoration-line-through text-muted';
            } else {
                doneWeekly--;
                item.style.opacity = '1';
                item.style.background = '#fff';
                item.querySelector('h6').className = 'fw-bold mb-1 text-truncate text-dark';
            }
            renderChart();
            if (jenis === 'MANUAL') {
                try {
                    await fetch(`<?= base_url('aktivitas/toggle/') ?>/${id}`);
                } catch (e) {
                    console.error(e);
                }
            }
        }

        document.getElementById('inputSearch').addEventListener('keyup', () => loadData(1));
        document.getElementById('inputFilter').addEventListener('change', () => loadData(1));
        document.getElementById('inputSort').addEventListener('change', () => loadData(1));
    </script>
</body>

</html>