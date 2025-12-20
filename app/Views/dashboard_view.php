<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Mahasiswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 80px;
        }

        /* LAYOUT FIT (PC LEBAR, MOBILE STACK) */
        .main-container {
            max-width: 1400px;
            /* Lebarin jadi 1400px biar PC puas */
            width: 95%;
            /* Kasih jarak dikit dari pinggir layar */
            margin: 0 auto;
        }

        /* Desktop Tweaks */
        @media (min-width: 992px) {
            body {
                padding-top: 30px;
            }

            .mobile-header,
            .bottom-nav {
                display: none !important;
            }

            .col-lg-4 {
                width: 30%;
            }

            /* Sidebar Profil 30% */
            .col-lg-8 {
                width: 70%;
            }

            /* Konten Tugas 70% */
        }

        /* Mobile Tweaks */
        @media (max-width: 991px) {
            .desktop-sidebar {
                display: none !important;
            }

            .main-container {
                width: 100%;
                padding: 0 15px;
            }

            .col-lg-4,
            .col-lg-8 {
                width: 100%;
            }
        }

        /* CARD STYLE */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .task-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            border-left: 5px solid #0d6efd;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            transition: 0.2s;
            position: relative;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .task-card.completed {
            background: #f9f9f9;
            border-left-color: #198754;
            opacity: 0.75;
        }

        .task-card.completed h6 {
            text-decoration: line-through;
            color: #aaa;
        }

        /* CHECKBOX */
        .form-check-input {
            width: 22px;
            height: 22px;
            cursor: pointer;
            border: 2px solid #dee2e6;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }

        /* CHART */
        .circular-chart {
            display: block;
            margin: 0 auto;
            width: 80px;
            /* Kunci ukuran lebar */
            height: 80px;
            /* Kunci ukuran tinggi */
        }

        .circle-bg {
            fill: none;
            stroke: rgba(255, 255, 255, 0.2);
            stroke-width: 3;
            /* Sedikit dipertebal */
        }

        .circle {
            fill: none;
            stroke-width: 3;
            /* Sedikit dipertebal */
            stroke-linecap: round;
            transition: stroke-dasharray 0.6s ease;
            stroke: #fff;
        }

        /* BOTTOM NAV (HP) */
        .bottom-nav {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 12px 25px;
            border-radius: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .nav-item {
            color: #aaa;
            font-size: 20px;
            transition: 0.2s;
        }

        .nav-item.active {
            color: #0d6efd;
        }

        .nav-item:hover {
            color: #0d6efd;
            transform: translateY(-2px);
        }

        /* TOMBOL TAMBAH (Floating Button di HP) */
        .btn-add-mobile {
            background: #0d6efd;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }
    </style>
</head>

<body>

    <div class="container main-container">
        <div class="row g-4">
            <div class="col-lg-4 mb-4">

                <div class="mobile-header p-3 bg-white mb-3 shadow-sm d-flex justify-content-between align-items-center rounded-4 mt-3">
                    <div>
                        <h6 class="text-muted mb-0 small">Halo,</h6>
                        <h5 class="fw-bold text-dark mb-0"><?= $cv['nama'] ?? 'Mahasiswa' ?> 👋</h5>
                    </div>
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="rounded-circle border" width="45" height="45">
                </div>

                <div class="desktop-sidebar" style="position: sticky; top: 30px;">
                    <div class="card mb-4 text-center p-4">
                        <div class="position-relative mx-auto mb-3" style="width: 100px;">
                            <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="rounded-circle border border-3 border-white shadow-sm" width="100" height="100" style="object-fit: cover;">
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-2"></span>
                        </div>
                        <h5 class="fw-bold mb-1 text-truncate"><?= $cv['nama'] ?></h5>
                        <p class="text-muted mb-3 small"><?= $cv['nim'] ?> • Mahasiswa UYM</p>
                        <div class="d-grid gap-2">
                            <a href="<?= base_url('profil/edit') ?>" class="btn btn-outline-primary rounded-pill btn-sm fw-bold">Edit Profil</a>
                            <a href="<?= base_url('cv') ?>" class="btn btn-primary rounded-pill btn-sm fw-bold shadow-sm">
                                <i class="fas fa-file-alt me-1"></i> Lihat CV Saya </a>
                            <a href="<?= base_url('auth/logout') ?>" class="btn btn-light text-danger rounded-pill btn-sm fw-bold">Logout</a>
                        </div>
                    </div>

                    <div class="card border-0 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden;">
                        <div class="card-body p-4 position-relative">
                            <i class="fas fa-chart-pie position-absolute text-white opacity-10" style="font-size: 150px; right: -30px; top: -30px;"></i>

                            <div class="d-flex justify-content-between align-items-center position-relative">
                                <div>
                                    <h5 class="fw-bold mb-1">Minggu Ini</h5>
                                    <small class="text-white-50">Progress Tugas</small>
                                    <h1 class="mt-2 mb-0 fw-bold" id="progressText"><?= $stats['persen'] ?? 0 ?>%</h1>
                                </div>
                                <div style="width: 80px; height: 80px;">
                                    <svg viewBox="0 0 36 36" class="circular-chart">
                                        <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                        <path id="progressCircle" class="circle" stroke-dasharray="<?= $stats['persen'] ?? 0 ?>, 100" stroke="#fff" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <form action="" method="get" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="bg-white p-2 rounded-pill shadow-sm d-flex align-items-center px-3 border">
                            <i class="fas fa-search text-muted me-2"></i>
                            <input type="text" name="search" class="form-control border-0 shadow-none bg-transparent"
                                placeholder="Cari tugas..." value="<?= $filter_data['keyword'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="filter" class="form-select rounded-pill border shadow-sm py-2" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            <option value="API" <?= ($filter_data['filter'] == 'API') ? 'selected' : '' ?>>Tugas Kuliah (API)</option>
                            <option value="MANUAL" <?= ($filter_data['filter'] == 'MANUAL') ? 'selected' : '' ?>>Kegiatan Pribadi</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sort" class="form-select rounded-pill border shadow-sm py-2" onchange="this.form.submit()">
                            <option value="asc" <?= ($filter_data['sort'] == 'asc') ? 'selected' : '' ?>>Deadline Terdekat</option>
                            <option value="desc" <?= ($filter_data['sort'] == 'desc') ? 'selected' : '' ?>>Deadline Terjauh</option>
                        </select>
                    </div>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <h5 class="fw-bold mb-0">Daftar Tugas/Aktivitas (<span id="totalTasks"><?= count($tugas) ?></span>)</h5>

                <a href="<?= base_url('aktivitas/create') ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold desktop-sidebar shadow-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Manual
                </a>
            </div>

            <div id="taskList" class="pb-5">
                <?php if (empty($tugas)): ?>
                    <div class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-25">
                        <p class="text-muted">Hore! Tidak ada tugas aktif.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($tugas as $t): ?>
                        <?php
                        $badgeClass = ($t['jenis'] == 'API') ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary';
                        $waktu = date('d M, H:i', strtotime($t['waktu']));
                        $checkedAttr = $t['is_done'] ? 'checked' : '';
                        $completedClass = $t['is_done'] ? 'completed' : '';
                        ?>

                        <div class="task-card d-flex flex-column flex-md-row align-items-md-center task-item <?= $completedClass ?>" data-title="<?= strtolower($t['judul']) ?>">

                            <div class="d-flex align-items-center flex-grow-1 mb-2 mb-md-0">
                                <div class="me-3">
                                    <input class="form-check-input task-checkbox" type="checkbox" onchange="updateProgress(this)" <?= $checkedAttr ?>>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark text-truncate" style="max-width: 300px;"><?= $t['judul'] ?></h6>
                                    <small class="text-muted d-block fw-bold" style="font-size: 0.8rem;">
                                        <i class="fas fa-book-open me-1 text-secondary"></i> <?= $t['matkul'] ?>
                                    </small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between justify-content-md-end ms-md-3 gap-2 mt-2 mt-md-0 pt-2 pt-md-0 border-top border-md-0" style="border-top-color: #f0f0f0;">
                                <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2"><?= $waktu ?></span>

                                <?php if ($t['jenis'] == 'MANUAL'): ?>
                                    <div class="d-flex gap-1">
                                        <?php if (!empty($t['file_bukti'])): ?>
                                            <a href="<?= $t['file_bukti'] ?>" target="_blank" class="btn btn-sm btn-light text-info border" title="Lihat Foto"><i class="fas fa-image"></i></a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('aktivitas/edit/' . $t['id']) ?>" class="btn btn-sm btn-light text-warning border" title="Edit"><i class="fas fa-pen"></i></a>
                                        <a href="<?= base_url('aktivitas/delete/' . $t['id']) ?>" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Hapus?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (isset($pager) && $pager['total_pages'] > 1): ?>
                <div class="d-flex justify-content-center gap-2 mb-5">
                    <?php if ($pager['has_prev']): ?>
                        <a href="?page=<?= $pager['current_page'] - 1 ?><?= $pager['params'] ?>" class="btn btn-white border rounded-pill px-3 shadow-sm"><i class="fas fa-chevron-left"></i> Prev</a>
                    <?php endif; ?>

                    <span class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Halaman <?= $pager['current_page'] ?></span>

                    <?php if ($pager['has_next']): ?>
                        <a href="?page=<?= $pager['current_page'] + 1 ?><?= $pager['params'] ?>" class="btn btn-white border rounded-pill px-3 shadow-sm">Next <i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
    </div>

    <div class="bottom-nav mobile-only">
        <a href="#" class="nav-item active"><i class="fas fa-home"></i></a>
        <a href="<?= base_url('profil/edit') ?>" class="nav-item"><i class="fas fa-user-edit"></i></a>
        <a href="<?= base_url('aktivitas/create') ?>" class="btn-add-mobile"><i class="fas fa-plus"></i></a> <a href="#" class="nav-item"><i class="fas fa-bell"></i></a>
        <a href="<?= base_url('auth/logout') ?>" class="nav-item text-danger"><i class="fas fa-sign-out-alt"></i></a>
    </div>

    <script>
        // FUNGSI UPDATE CHART REALTIME
        function updateProgress(checkbox) {
            // 1. Efek Visual di Card (Coret Teks)
            const card = checkbox.closest('.task-card');
            if (checkbox.checked) {
                card.classList.add('completed');
            } else {
                card.classList.remove('completed');
            }

            // 2. Hitung Persentase Baru
            const total = document.querySelectorAll('.task-checkbox').length;
            const checked = document.querySelectorAll('.task-checkbox:checked').length;

            let percent = 0;
            if (total > 0) {
                percent = Math.round((checked / total) * 100);
            }

            // 3. Update Angka & Lingkaran
            // Update Teks Persen
            const textElement = document.getElementById('progressText');
            if (textElement) textElement.innerText = percent + "%";

            // Update Lingkaran SVG
            const circleElement = document.getElementById('progressCircle');
            if (circleElement) {
                // Format stroke-dasharray="isi, total" (total lingkaran = 100)
                circleElement.setAttribute('stroke-dasharray', percent + ", 100");
            }
        }

        // FUNGSI PENCARIAN
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            document.querySelectorAll('.task-item').forEach(task => {
                let title = task.getAttribute('data-title');
                if (title.includes(value)) {
                    task.style.display = "flex"; // Munculin (pake flex biar layout gak rusak)
                } else {
                    task.style.display = "none"; // Umpetin
                }
            });
        });

        // JALANKAN SEKALI SAAT LOAD (Biar kalo ada yg udah diceklis dari DB, chartnya bener)
        window.onload = function() {
            // Trigger perhitungan awal
            const anyCheckbox = document.querySelector('.task-checkbox');
            if (anyCheckbox) updateProgress(anyCheckbox);
        };
    </script>

</body>

</html>