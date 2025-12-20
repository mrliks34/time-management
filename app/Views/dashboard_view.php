<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Mahasiswa</title>

    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }

        /* --- GAYA KHUSUS AGAR BAGUS DI PC & HP --- */
        .main-container {
            max-width: 1200px;
            /* Di PC lebar */
            margin: 0 auto;
            padding-bottom: 80px;
        }

        @media (max-width: 768px) {
            .main-container {
                max-width: 100%;
                /* Di HP Full */
                padding: 0;
            }

            .desktop-only {
                display: none !important;
            }

            /* Sembunyikan elemen PC di HP */
            .card-profile-pc {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .mobile-header {
                display: none;
            }

            /* Sembunyikan header HP di PC */
            .bottom-nav {
                display: none !important;
            }

            /* Sembunyikan nav bawah di PC */
            body {
                padding-top: 40px;
            }
        }

        /* CARD TUGAS */
        .task-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            border-left: 5px solid #0d6efd;
            /* Aksen biru */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
            cursor: pointer;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Efek saat tugas diceklis */
        .task-card.completed {
            background-color: #f8f9fa;
            border-left-color: #198754;
            /* Jadi Hijau */
            opacity: 0.7;
        }

        .task-card.completed h6 {
            text-decoration: line-through;
            color: #aaa;
        }

        /* CHECKBOX CUSTOM */
        .form-check-input {
            width: 25px;
            height: 25px;
            cursor: pointer;
            border: 2px solid #ccc;
        }

        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }

        /* CHART */
        .circular-chart {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            max-height: 150px;
        }

        .circle-bg {
            fill: none;
            stroke: #eee;
            stroke-width: 3.8;
        }

        .circle {
            fill: none;
            stroke-width: 2.8;
            stroke-linecap: round;
            transition: stroke-dasharray 0.6s ease;
            /* Animasi Gerak */
            stroke: #4e73df;
        }

        /* BOTTOM NAV (HP Only) */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #fff;
            padding: 12px 0;
            display: flex;
            justify-content: space-around;
            border-top: 1px solid #eee;
            z-index: 1000;
        }

        .nav-item {
            color: #ccc;
            font-size: 22px;
            position: relative;
        }

        .nav-item.active {
            color: #0d6efd;
        }
    </style>
</head>

<body>

    <div class="container main-container">
        <div class="row">

            <div class="col-lg-4 mb-4">

                <div class="mobile-header p-3 bg-white mb-3 shadow-sm d-flex justify-content-between align-items-center rounded-bottom">
                    <div>
                        <h6 class="text-muted mb-0">Halo,</h6>
                        <h4 class="fw-bold text-dark mb-0"><?= $cv['nama'] ?? 'Mahasiswa' ?> 👋</h4>
                    </div>
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="rounded-circle border" width="50">
                </div>

                <div class="card border-0 shadow-sm mb-4 card-profile-pc text-center p-4">
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="rounded-circle mx-auto mb-3 border border-3" width="100">
                    <h5 class="fw-bold"><?= $cv['nama'] ?></h5>
                    <p class="text-muted mb-2"><?= $cv['role'] ?? 'Mahasiswa' ?></p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('profil/edit') ?>" class="btn btn-outline-primary w-100 rounded-pill mb-2">Edit Profil</a>
                        <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1">Minggu Ini</h5>
                                <small class="text-white-50">Tugas Selesai</small>
                                <h2 class="mt-2 mb-0" id="progressText">0%</h2>
                            </div>
                            <div style="width: 90px;">
                                <svg viewBox="0 0 36 36" class="circular-chart">
                                    <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                    <path id="progressCircle" class="circle" stroke-dasharray="0, 100" stroke="#fff" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-8">

                <div class="bg-white p-3 rounded shadow-sm mb-4">
                    <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="🔍 Cari tugas kuliah..." style="border-radius: 20px;">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                    <h5 class="fw-bold mb-0">Daftar Tugas (<span id="totalTasks"><?= count($tugas) ?></span>)</h5>
                    <small class="text-muted">Centang untuk selesai</small>
                </div>

                <div id="taskList" class="pb-3">
                    <?php if (empty($tugas)): ?>
                        <div class="text-center py-5">
                            <p class="text-muted">Hore! Tidak ada tugas aktif.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tugas as $t): ?>
                            <?php
                            $badgeClass = ($t['jenis'] == 'API') ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary';
                            $waktu = date('d M, H:i', strtotime($t['waktu']));

                            // Logika Auto Checklist
                            $checkedAttr = $t['is_done'] ? 'checked' : '';
                            $completedClass = $t['is_done'] ? 'completed' : '';
                            ?>
                            <div class="task-card d-flex align-items-center task-item <?= $completedClass ?>" data-title="<?= strtolower($t['judul']) ?>">
                                <div class="me-3">
                                    <input class="form-check-input task-checkbox" type="checkbox" onchange="updateProgress(this)" <?= $checkedAttr ?>>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1 text-dark"><?= $t['judul'] ?></h6>
                                    <small class="text-muted d-block fw-bold" style="font-size: 0.85rem;">
                                        <i class="fas fa-book-open me-1 text-secondary"></i> <?= $t['matkul'] ?>
                                    </small>
                                </div>
                                <div class="text-end ms-2">
                                    <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2"><?= $waktu ?></span>
                                    <?php if ($t['jenis'] == 'MANUAL'): ?>
                                        <a href="<?= base_url('aktivitas/delete/' . $t['id']) ?>" class="text-danger ms-2" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($pager['total_pages'] > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                        <?php if ($pager['has_prev']): ?>
                            <a href="?page=<?= $pager['current_page'] - 1 ?>" class="btn btn-outline-primary rounded-pill px-4 btn-sm fw-bold">
                                <i class="fas fa-arrow-left me-1"></i> Prev
                            </a>
                        <?php else: ?>
                            <button class="btn btn-outline-secondary rounded-pill px-4 btn-sm" disabled>Prev</button>
                        <?php endif; ?>

                        <span class="text-muted small fw-bold">Halaman <?= $pager['current_page'] ?> dari <?= $pager['total_pages'] ?></span>

                        <?php if ($pager['has_next']): ?>
                            <a href="?page=<?= $pager['current_page'] + 1 ?>" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm">
                                Next <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-outline-secondary rounded-pill px-4 btn-sm" disabled>Next</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <a href="<?= base_url('aktivitas/create') ?>" class="btn btn-primary w-100 py-3 rounded-pill shadow mt-3 fw-bold text-white">
                    <i class="fas fa-plus me-2"></i> Tambah Tugas Baru
                </a>
            </div>

        </div>
    </div>

    <div class="bottom-nav shadow-lg">
        <a href="#" class="nav-item active"><i class="fas fa-home"></i></a>

        <a href="#" class="nav-item"><i class="fas fa-calendar-alt"></i></a>

        <a href="<?= base_url('aktivitas/create') ?>" class="nav-item">
            <i class="fas fa-plus-circle text-primary" style="font-size: 45px; margin-top: -15px; filter: drop-shadow(0 4px 5px rgba(13, 110, 253, 0.3));"></i>
        </a>

        <a href="#" class="nav-item"><i class="fas fa-bell"></i></a>

        <a href="<?= base_url('auth/logout') ?>" class="nav-item text-danger">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>

    <script>
        // 1. Logic Chart Realtime
        function updateProgress(checkbox) {
            // Efek Coret Teks
            const card = checkbox.closest('.task-card');
            if (checkbox.checked) {
                card.classList.add('completed');
            } else {
                card.classList.remove('completed');
            }

            // Hitung Persentase
            const total = document.querySelectorAll('.task-checkbox').length;
            const checked = document.querySelectorAll('.task-checkbox:checked').length;

            let percent = 0;
            if (total > 0) {
                percent = Math.round((checked / total) * 100);
            }

            // Update Angka Teks
            document.getElementById('progressText').innerText = percent + "%";

            // Update Lingkaran Chart (Stroke Dasharray)
            // Format: "isi, sisa" -> "60, 100"
            document.getElementById('progressCircle').setAttribute('stroke-dasharray', percent + ", 100");
        }

        // 2. Logic Search
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            let tasks = document.querySelectorAll('.task-item');

            tasks.forEach(function(task) {
                let title = task.getAttribute('data-title');
                if (title.includes(value)) {
                    task.style.display = "flex"; // Balikin ke flex biar rapi
                } else {
                    task.style.display = "none";
                }
            });
        });
    </script>

</body>

</html>