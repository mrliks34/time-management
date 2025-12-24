<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Public CV - Mahasiswa UYM</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 50px;
            color: #333;
        }

        .card-box {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .profile-img {
            object-fit: cover;
        }

        h2 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        h5 {
            font-weight: 700;
            color: #007bff;
            text-transform: uppercase;
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .ribbon {
            position: fixed;
            top: 25px;
            left: -35px;
            width: 150px;
            background: #ffc107;
            color: #000;
            text-align: center;
            transform: rotate(-45deg);
            z-index: 9999;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border: 2px dashed #000;
        }

        @media print {
            body {
                background: white;
                -webkit-print-color-adjust: exact;
            }

            .no-print,
            .ribbon {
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

            a {
                text-decoration: none;
                color: #000;
            }

            .hide-nim-print {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .card-box {
                padding: 20px;
            }

            .profile-img {
                width: 100px;
                height: 100px;
            }

            .ribbon {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="ribbon">CONTOH</div>

    <div class="container mt-3 mb-3 no-print">
        <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark fw-bold">PUBLIC PREVIEW</span>
                <div class="form-check form-switch m-0 ms-2 d-none d-md-block">
                    <input class="form-check-input" type="checkbox" id="toggleNim">
                    <label class="form-check-label small text-muted" for="toggleNim">Hide NIM (Print)</label>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-pill fw-bold px-3"><i class="fas fa-print"></i></button>
                <a href="<?= base_url('auth/login') ?>" class="btn btn-primary btn-sm rounded-pill fw-bold px-4 shadow-sm"><i class="fas fa-sign-in-alt me-1"></i> Login Mahasiswa</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card-box">
            <div class="text-center mb-4">
                <img src="<?= $cv['foto'] ?>" class="rounded-circle mb-3 border profile-img" width="130" height="130">
                <h2><?= $cv['nama'] ?></h2>
                <p class="text-primary fw-bold mb-1" id="nim-container"><?= $cv['nim'] ?> • Mahasiswa UYM</p>
                <p class="text-muted small mx-auto mb-2" style="max-width: 600px;"><?= $cv['deskripsi'] ?></p>
                <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap small">
                    <span class="badge bg-light text-dark border"><i class="fas fa-envelope me-1"></i> <?= $cv['email'] ?></span>
                    <span class="badge bg-light text-dark border"><i class="fas fa-phone me-1"></i> <?= $cv['no_hp'] ?></span>
                    <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt me-1"></i> <?= $cv['alamat'] ?></span>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-7 pe-md-4 border-end-md">
                    <h5><i class="fas fa-graduation-cap me-2"></i> PENDIDIKAN</h5>
                    <?php foreach ($cv['pendidikan'] as $edu): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between fw-bold">
                                <span><?= $edu['nama_sekolah'] ?></span>
                                <span class="small text-muted"><?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?></span>
                            </div>
                            <small class="text-dark d-block"><?= $edu['jenjang'] ?> • <?= $edu['jurusan'] ?></small>
                            <?php if (!empty($edu['deskripsi'])): ?><p class="small text-muted mt-1 mb-0 fst-italic">"<?= $edu['deskripsi'] ?>"</p><?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <h5 class="mt-4"><i class="fas fa-briefcase me-2"></i> PENGALAMAN & ORGANISASI</h5>
                    <?php foreach ($cv['pengalaman'] as $exp): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between fw-bold">
                                <span><?= $exp['posisi'] ?></span>
                                <span class="small text-muted"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></span>
                            </div>
                            <small class="text-dark d-block fw-bold"><?= $exp['perusahaan'] ?></small>
                            <p class="small text-muted fst-italic mb-0">"<?= $exp['deskripsi'] ?>"</p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                    <h5><i class="fas fa-tools me-2"></i> KEAHLIAN</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php foreach ($cv['skill'] as $s): ?>
                            <span class="badge bg-light text-dark border px-3 py-2 fw-normal"><?= is_array($s) ? $s['nama_skill'] : $s ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="p-3 bg-light rounded text-center border no-print">
                        <small class="text-muted fw-bold d-block">Kampus</small><span>Universitas Yatsi Madani</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-box mt-3 page-break">
            <h5 class="text-primary mb-3">AKTIVITAS & PORTOFOLIO (CONTOH)</h5>

            <form action="" method="get" class="row g-2 mb-3 no-print">
                <div class="col-md-5 col-12"><input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="🔍 Cari aktivitas..." value="<?= esc($filters['search'] ?? '') ?>"></div>
                <div class="col-md-3 col-6">
                    <select name="filter" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="ALL" <?= ($filters['filter'] == 'ALL') ? 'selected' : '' ?>>Semua Tipe</option>
                        <option value="Tugas Kuliah" <?= ($filters['filter'] == 'Tugas Kuliah') ? 'selected' : '' ?>>Tugas Kuliah</option>
                        <option value="Kegiatan Pribadi" <?= ($filters['filter'] == 'Kegiatan Pribadi') ? 'selected' : '' ?>>Pribadi</option>
                    </select>
                </div>
                <div class="col-md-3 col-6">
                    <select name="sort" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="terbaru" <?= ($filters['sort'] == 'terbaru') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="terlama" <?= ($filters['sort'] == 'terlama') ? 'selected' : '' ?>>Terlama</option>
                        <option value="az" <?= ($filters['sort'] == 'az') ? 'selected' : '' ?>>A-Z</option>
                        <option value="za" <?= ($filters['sort'] == 'za') ? 'selected' : '' ?>>Z-A</option>
                    </select>
                </div>
                <div class="col-md-1 col-12"><button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill"><i class="fas fa-search"></i></button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Waktu</th>
                            <th>Aktivitas</th>
                            <th width="15%" class="text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tugas)): ?><tr>
                                <td colspan="4" class="text-center py-3">Tidak ada data.</td>
                            </tr><?php else: ?>
                            <?php $no = 1 + (($pager['current'] - 1) * 10);
                                    foreach ($tugas as $t): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($t['waktu'])) ?></td>
                                    <td>
                                        <div class="fw-bold"><?= $t['nama'] ?></div>
                                        <?php $bg = ($t['jenis'] == 'Tugas Kuliah') ? 'bg-danger text-danger' : 'bg-primary text-primary'; ?>
                                        <span class="badge <?= $bg ?> bg-opacity-10 border"><?= $t['jenis'] ?></span>
                                    </td>
                                    <td class="text-center"><span class="text-muted small">-</span></td>
                                </tr>
                        <?php endforeach;
                                endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($pager['total'] > 1): ?>
                <div class="d-flex justify-content-center gap-2 mt-3 no-print">
                    <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['prev'] ? 'disabled' : '' ?>">Prev</a>
                    <span class="btn btn-sm btn-light border rounded-pill px-3"><?= $pager['current'] ?></span>
                    <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['next'] ? 'disabled' : '' ?>">Next</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center small text-muted mt-4 no-print mb-5">&copy; <?= date('Y') ?> Mahasiswa UYM (Public Preview)</div>
    </div>

    <script>
        const nimToggle = document.getElementById('toggleNim');
        const nimContainer = document.getElementById('nim-container');
        if (nimToggle) {
            nimToggle.addEventListener('change', function() {
                if (this.checked) {
                    nimContainer.classList.add('hide-nim-print');
                } else {
                    nimContainer.classList.remove('hide-nim-print');
                }
            });
        }
    </script>
</body>

</html>