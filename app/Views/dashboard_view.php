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

        @media (max-width: 1024px) {
            .sticky-sidebar {
                position: relative !important;
                top: 0 !important;
                margin-bottom: 20px;
                z-index: 1;

            }

            .card-box {
                margin-bottom: 15px;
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
        // Variable Global
        let currentStats = {
            total: 0,
            done: 0
        };
        let weeklyChartInstance = null;
        let currentPage = 1;

        document.addEventListener("DOMContentLoaded", function() {
            // 1. Init Chart (Kosong dulu)
            const ctx = document.getElementById('weeklyChart').getContext('2d');
            weeklyChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Selesai',
                        data: [0, 0, 0, 0, 0, 0, 0], // Nanti diisi loadData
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
                            display: true,
                            beginAtZero: true,
                            ticks: {
                                color: '#fff',
                                stepSize: 1
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.1)'
                            }
                        }
                    }
                }
            });

            // 2. Load Data Pertama Kali
            loadData(1);
        });

        async function loadData(page = 1) {
            currentPage = page;
            const listArea = document.getElementById('taskListArea');
            if (listArea) listArea.style.opacity = '0.5';

            try {
                const search = document.getElementById('inputSearch').value;
                const filter = document.getElementById('inputFilter').value;
                const sort = document.getElementById('inputSort').value;

                // Fetch ke Dashboard Controller
                const res = await fetch(`<?= base_url('dashboard/load_data') ?>?page=${page}&search=${search}&filter=${filter}&sort=${sort}`);
                const data = await res.json();

                // Render UI
                renderTaskList(data.tugas);
                renderPagination(data.pager);

                // Simpan Stats ke Global (buat update manual nanti)
                currentStats.total = data.stats.total_week;
                currentStats.done = data.stats.done_week;

                // Update Grafik dari Data Server
                updateProgressUI(data.stats.persen);
                if (weeklyChartInstance) {
                    weeklyChartInstance.data.datasets[0].data = data.dailyStats;
                    weeklyChartInstance.update();
                }

            } catch (e) {
                console.error("Error loading data:", e);
            }
            if (listArea) listArea.style.opacity = '1';
        }

        // --- FUNGSI KLIK CHECKBOX (INSTANT UPDATE) ---
        function toggleTask(checkbox, id) {
            const card = checkbox.closest('.task-item');
            const title = card.querySelector('h6');

            // Elemen label tanggal selesai
            let labelDate = card.querySelector('.finished-label');
            if (!labelDate) {
                const divWrapper = card.querySelector('.flex-grow-1');
                labelDate = document.createElement('small');
                labelDate.className = 'finished-label d-block text-success fst-italic mt-1';
                labelDate.style.fontSize = '0.75rem';
                divWrapper.appendChild(labelDate);
            }

            const isChecked = checkbox.checked;

            // 1. UPDATE VISUAL KARTU & HITUNG CHART (Optimistic UI)
            // Hitung Hari Ini (0-6) -> JS: 0=Minggu, 1=Senin...
            const jsDay = new Date().getDay();
            // Convert ke Chart Index kita (0=Senin, 6=Minggu)
            const chartIndex = (jsDay === 0) ? 6 : jsDay - 1;

            if (isChecked) {
                // A. Tampilan Checked
                card.style.opacity = '0.5';
                card.style.background = '#f9f9f9';
                title.classList.add('text-decoration-line-through', 'text-muted');
                title.classList.remove('text-dark');

                // B. Tambah Stats & Chart
                currentStats.done++;
                if (weeklyChartInstance) {
                    weeklyChartInstance.data.datasets[0].data[chartIndex]++;
                    weeklyChartInstance.update();
                }
            } else {
                // A. Tampilan Unchecked
                card.style.opacity = '1';
                card.style.background = '#fff';
                title.classList.remove('text-decoration-line-through', 'text-muted');
                title.classList.add('text-dark');
                labelDate.innerText = ''; // Hapus label tanggal

                // B. Kurang Stats & Chart
                currentStats.done--;
                if (weeklyChartInstance) {
                    // Cegah minus
                    if (weeklyChartInstance.data.datasets[0].data[chartIndex] > 0) {
                        weeklyChartInstance.data.datasets[0].data[chartIndex]--;
                        weeklyChartInstance.update();
                    }
                }
            }

            // 2. UPDATE DONUT PERSEN
            if (currentStats.done < 0) currentStats.done = 0;
            if (currentStats.done > currentStats.total) currentStats.done = currentStats.total;

            let newPercent = 0;
            if (currentStats.total > 0) {
                newPercent = Math.round((currentStats.done / currentStats.total) * 100);
            }
            updateProgressUI(newPercent);

            // 3. KIRIM KE SERVER (DI BACKGROUND)
            fetch(`<?= base_url('aktivitas/toggle/') ?>/${id}`)
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        // Jika sukses checked, tampilkan label tanggal dari server
                        if (isChecked && res.finished_at_label) {
                            labelDate.innerText = "✓ " + res.finished_at_label;
                        }
                    } else {
                        // Jika error, kembalikan tampilan
                        checkbox.checked = !isChecked;
                        alert("Gagal update: " + (res.message || 'Unknown error'));
                        loadData(currentPage); // Reload biar sinkron
                    }
                })
                .catch(err => console.error(err));
        }

        function updateProgressUI(persen) {
            const text = document.getElementById('progressText');
            const circle = document.getElementById('progressCircle');
            if (text) text.innerText = persen + "%";
            if (circle) circle.setAttribute('stroke-dasharray', persen + ", 100");
        }

        // --- RENDER LIST ---
        function renderTaskList(tugas) {
            const container = document.getElementById('taskListArea');
            if (!tugas || tugas.length === 0) {
                container.innerHTML = `<div class="text-center py-5 text-muted"><i class="fas fa-search mb-3 opacity-25" style="font-size: 3rem;"></i><br>Tidak ada tugas.</div>`;
                return;
            }

            let html = '';
            tugas.forEach(t => {
                const isApi = (t.jenis === 'API');
                const badgeColor = isApi ? 'text-danger bg-danger bg-opacity-10' : 'text-primary bg-primary bg-opacity-10';
                const badgeLabel = isApi ? 'Kampus' : 'Pribadi';

                // Format Tanggal Deadline
                const d = new Date(t.waktu);
                const dateStr = d.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short'
                }) + ', ' + d.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // Format Tanggal Selesai (Jika ada finished_at)
                let finishedLabel = '';
                if (t.is_done && t.finished_at) {
                    const f = new Date(t.finished_at);
                    const fStr = f.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        day: '2-digit',
                        month: 'short'
                    }) + ' ' + f.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    finishedLabel = `<small class="finished-label d-block text-success fst-italic mt-1" style="font-size: 0.75rem;">✓ Selesai: ${fStr}</small>`;
                } else if (t.is_done) {
                    // Fallback elemen kosong biar JS gak bingung
                    finishedLabel = `<small class="finished-label d-block text-success fst-italic mt-1" style="font-size: 0.75rem;"></small>`;
                }

                const opacity = t.is_done ? '0.5' : '1';
                const decor = t.is_done ? 'text-decoration-line-through text-muted' : 'text-dark';
                const bg = t.is_done ? '#f9f9f9' : '#fff';

                let btns = '';
                if (!isApi) {
                    const imgBtn = t.file_bukti ? `<a href="${t.file_bukti}" target="_blank" class="text-info btn btn-sm btn-light border py-0 px-1 me-1"><i class="fas fa-image"></i></a>` : '';
                    btns = `${imgBtn}<a href="<?= base_url('aktivitas/edit/') ?>/${t.id}" class="text-warning btn btn-sm btn-light border py-0 px-1 me-1"><i class="fas fa-pen"></i></a><a href="<?= base_url('aktivitas/delete/') ?>/${t.id}" class="text-danger btn btn-sm btn-light border py-0 px-1" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>`;
                }

                html += `
                <div class="task-card d-flex align-items-center task-item mb-3" style="opacity: ${opacity}; background: ${bg};" data-id="${t.id}">
                    <div class="me-3">
                        <input class="form-check-input task-checkbox" type="checkbox" onchange="toggleTask(this, ${t.id})" ${t.is_done ? 'checked' : ''} ${isApi ? 'disabled' : ''}>
                    </div>
                    <div class="flex-grow-1" style="min-width: 0;">
                        <h6 class="fw-bold mb-1 text-truncate ${decor}">${t.judul}</h6>
                        <small class="text-muted fw-bold text-truncate d-block">
                            <span class="badge ${badgeColor} me-1" style="font-size: 0.7rem;">${badgeLabel}</span> ${t.matkul}
                        </small>
                        ${finishedLabel}
                    </div>
                    <div class="text-end ms-2 d-flex align-items-center gap-2">
                        <span class="small text-muted fw-bold">${dateStr}</span>
                        ${btns}
                    </div>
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

        // Listener Filter
        document.getElementById('inputSearch').addEventListener('keyup', () => loadData(1));
        document.getElementById('inputFilter').addEventListener('change', () => loadData(1));
        document.getElementById('inputSort').addEventListener('change', () => loadData(1));
    </script>
</body>

</html>