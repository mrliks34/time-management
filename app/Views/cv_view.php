<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Curriculum Vitae - <?= $cv['nama'] ?? 'Mahasiswa' ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding-bottom: 80px;
        }

        /* CARD STYLE - DESKTOP */
        .card-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 40px;
            /* Padding Gede buat Desktop */
            margin-top: 20px;
            border: 1px solid #eee;
        }

        /* KHUSUS PRINT */
        @media print {
            body {
                background: white;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .card-box {
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0;
            }

            .page-break {
                page-break-before: always;
            }
        }

        /* --- MOBILE RESPONSIVE TWEAKS (PENTING!) --- */
        @media (max-width: 768px) {

            /* 1. Padding Card Dikecilin biar muat di HP */
            .card-box {
                padding: 20px;
                margin-top: 10px;
            }

            /* 2. Foto Profil Dikecilin */
            .profile-img {
                width: 100px;
                height: 100px;
            }

            /* 3. Font Size Disesuaikan */
            h2 {
                font-size: 1.5rem;
            }

            h4 {
                font-size: 1.2rem;
            }

            /* 4. Tabel bisa discroll ke samping biar gak gepeng */
            .table-responsive {
                overflow-x: auto;
            }

            /* 5. Tombol Dashboard/Cetak jadi Full Width */
            .nav-buttons .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .nav-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-3 mt-md-4 no-print">
        <div class="d-flex justify-content-between align-items-center nav-buttons">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary rounded-pill px-4 fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Dashboard
            </a>
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 fw-bold">
                <i class="fas fa-print me-2"></i> Cetak PDF
            </button>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="card-box">
                    <div class="text-center mb-4">
                        <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama'] ?? 'User') ?>"
                            class="rounded-circle mb-3 border border-3 border-white shadow-sm profile-img"
                            width="130" height="130" style="object-fit: cover;">

                        <h2 class="fw-bold mb-1"><?= $cv['nama'] ?? 'Nama Tidak Ditemukan' ?></h2>
                        <p class="text-primary fw-bold mb-2"><?= $cv['nim'] ?? '-' ?> • <?= $cv['prodi'] ?? 'Mahasiswa UYM' ?></p>

                        <p class="text-muted small mx-auto" style="max-width: 600px;">
                            <?= $cv['tentang'] ?? '-' ?>
                        </p>

                        <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                            <?php if (!empty($cv['email'])): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-envelope me-1"></i> <?= $cv['email'] ?></span>
                            <?php endif; ?>
                            <?php if (!empty($cv['hp']) || !empty($cv['no_hp'])): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-phone me-1"></i> <?= $cv['hp'] ?? $cv['no_hp'] ?></span>
                            <?php endif; ?>
                            <?php if (!empty($cv['alamat'])): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt me-1"></i> <?= $cv['alamat'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-7 border-end-md">
                            <h5 class="fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i> Pendidikan</h5>
                            <?php if (!empty($cv['pendidikan'])): ?>
                                <?php foreach ($cv['pendidikan'] as $edu): ?>
                                    <div class="mb-3 ps-2 border-start border-3 border-primary">
                                        <h6 class="fw-bold mb-0"><?= $edu['sekolah'] ?? $edu['nama_sekolah'] ?? '-' ?></h6>
                                        <small class="text-muted d-block"><?= $edu['tahun'] ?? $edu['periode'] ?? '-' ?></small>
                                        <small class="text-dark"><?= $edu['jurusan'] ?? '' ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted small">Belum ada data pendidikan.</p>
                            <?php endif; ?>

                            <?php if (!empty($cv['organisasi'])): ?>
                                <h5 class="fw-bold text-success mt-4 mb-3"><i class="fas fa-users me-2"></i> Organisasi</h5>
                                <?php foreach ($cv['organisasi'] as $org): ?>
                                    <div class="mb-3 ps-2 border-start border-3 border-success">
                                        <h6 class="fw-bold mb-0"><?= $org['nama'] ?? $org['nama_organisasi'] ?? '-' ?></h6>
                                        <small class="text-muted d-block"><?= $org['tahun'] ?? $org['periode'] ?? '-' ?></small>
                                        <small class="text-dark"><?= $org['jabatan'] ?? '' ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-5 ps-md-4 mt-4 mt-md-0">
                            <?php if (!empty($cv['skill'])): ?>
                                <h5 class="fw-bold text-info mb-3"><i class="fas fa-tools me-2"></i> Keahlian</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($cv['skill'] as $s): ?>
                                        <span class="badge bg-info bg-opacity-10 text-dark border border-info rounded-pill px-3 py-2">
                                            <?= is_array($s) ? ($s['nama_skill'] ?? $s) : $s ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="mt-4 p-3 bg-light rounded text-center border">
                                <small class="text-muted fw-bold">Kampus</small>
                                <h6 class="mb-0"><?= $cv['kampus'] ?? 'Universitas Yatsi Madani' ?></h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-box mt-4 page-break">
                    <h4 class="fw-bold mb-4"><i class="fas fa-calendar-check me-2 text-primary"></i> Aktivitas Saya</h4>

                    <form action="" method="get" class="row g-2 mb-4 no-print">
                        <div class="col-12 col-md-8">
                            <input type="text" name="search" class="form-control rounded-pill bg-light border-0"
                                placeholder="🔍 Cari aktivitas..." value="<?= esc($filters['search'] ?? '') ?>">
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="filter" class="form-select rounded-pill bg-light border-0" onchange="this.form.submit()">
                                <option value="ALL">Semua</option>
                                <option value="Tugas Kuliah">Tugas</option>
                                <option value="Kegiatan Pribadi">Pribadi</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">Cari</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="min-width: 500px;">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="25%">Waktu</th>
                                    <th>Aktivitas</th>
                                    <th width="20%">Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tugas)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas tercatat.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1 + (($pager['current'] ?? 1 - 1) * 10); ?>
                                    <?php foreach ($tugas as $t): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="fw-bold"><?= date('d M Y', strtotime($t['waktu'])) ?></div>
                                                <small class="text-muted"><?= date('H:i', strtotime($t['waktu'])) ?></small>
                                            </td>
                                            <td class="fw-bold">
                                                <?= $t['nama'] ?? $t['judul'] ?>
                                                <?php if (!empty($t['keterangan']) && $t['keterangan'] != 'Pribadi'): ?>
                                                    <br><small class="text-muted"><i class="fas fa-book me-1"></i> <?= $t['keterangan'] ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $jenis = $t['jenis'] ?? 'Kegiatan Pribadi';
                                                $bg = ($jenis == 'Tugas Kuliah') ? 'bg-primary' : 'bg-success';
                                                ?>
                                                <span class="badge <?= $bg ?> bg-opacity-75 rounded-pill"><?= $jenis ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (isset($pager) && $pager['total'] > 1): ?>
                        <div class="d-flex justify-content-center gap-2 mt-4 no-print">
                            <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['prev'] ? 'disabled' : '' ?>">Prev</a>
                            <span class="btn btn-sm btn-light border rounded-pill px-3">Hal <?= $pager['current'] ?></span>
                            <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['next'] ? 'disabled' : '' ?>">Next</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4 text-muted small no-print mb-5">
                    &copy; <?= date('Y') ?> Dashboard Mahasiswa UYM.
                </div>

            </div>
        </div>
    </div>

</body>

</html>