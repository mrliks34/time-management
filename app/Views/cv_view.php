<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= $cv['nama'] ?? 'Mahasiswa' ?></title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 50px;
            color: #222;
        }

        /* Layout Padat */
        .card-box {
            background: #fff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .profile-img {
            object-fit: cover;
        }

        h2 {
            font-size: 1.6rem;
            margin-bottom: 2px;
            font-weight: 800;
        }

        h5 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        p {
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .small {
            font-size: 0.85rem;
        }

        /* Print Config */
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
                margin-bottom: 20px;
            }

            .page-break {
                page-break-before: always;
            }

            a {
                text-decoration: none;
                color: #000;
            }

            /* Kelas khusus sembunyikan NIM */
            .hide-nim-print {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .card-box {
                padding: 15px;
            }

            .profile-img {
                width: 90px;
                height: 90px;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-3 mb-3 no-print">
        <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm">
            <div>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary btn-sm rounded-pill fw-bold px-3">Dashboard</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" id="toggleNim">
                    <label class="form-check-label small" for="toggleNim">Sembunyikan NIM saat cetak</label>
                </div>
                <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill fw-bold px-4"><i class="fas fa-print me-1"></i> Cetak</button>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card-box">
            <div class="row align-items-center mb-4">
                <div class="col-md-2 text-center text-md-start">
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle border profile-img" width="110" height="110">
                </div>
                <div class="col-md-10 text-center text-md-start">
                    <h2><?= $cv['nama'] ?></h2>
                    <p class="text-primary fw-bold mb-1" id="nim-container"><?= $cv['nim'] ?></p>

                    <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 small text-muted mb-2">
                        <?php if (!empty($cv['email'])): ?><span><i class="fas fa-envelope me-1"></i> <?= $cv['email'] ?></span><?php endif; ?>
                        <?php if (!empty($cv['no_hp'])): ?><span><i class="fas fa-phone me-1"></i> <?= $cv['no_hp'] ?></span><?php endif; ?>
                        <?php if (!empty($cv['alamat'])): ?><span><i class="fas fa-map-marker-alt me-1"></i> <?= $cv['alamat'] ?></span><?php endif; ?>
                    </div>
                    <p class="small text-muted" style="max-width: 700px;"><?= $cv['deskripsi'] ?? $cv['tentang'] ?? '' ?></p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-7 pe-md-4">
                    <h5 class="text-primary mt-2">Pendidikan</h5>
                    <?php if (!empty($cv['pendidikan'])): foreach ($cv['pendidikan'] as $edu): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span><?= $edu['nama_sekolah'] ?></span>
                                    <span class="small text-muted"><?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?></span>
                                </div>
                                <div class="small"><?= $edu['jenjang'] ?> <?= !empty($edu['jurusan']) ? '• ' . $edu['jurusan'] : '' ?></div>
                            </div>
                    <?php endforeach;
                    else: echo '<p class="small text-muted">-</p>';
                    endif; ?>

                    <h5 class="text-success mt-4">Pengalaman & Organisasi</h5>
                    <?php if (!empty($cv['pengalaman'])): foreach ($cv['pengalaman'] as $exp): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span><?= $exp['posisi'] ?></span>
                                    <span class="small text-muted"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></span>
                                </div>
                                <div class="small fw-bold text-secondary"><?= $exp['perusahaan'] ?></div>
                                <p class="small text-muted fst-italic">"<?= $exp['deskripsi'] ?>"</p>
                            </div>
                    <?php endforeach;
                    else: echo '<p class="small text-muted">-</p>';
                    endif; ?>
                </div>

                <div class="col-md-5 border-start-md ps-md-4">
                    <h5 class="text-info mt-2">Keahlian</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php if (!empty($cv['skill'])): foreach ($cv['skill'] as $s): ?>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal"><?= $s['nama_skill'] ?></span>
                        <?php endforeach;
                        else: echo '<p class="small text-muted">-</p>';
                        endif; ?>
                    </div>

                    <div class="p-3 bg-light rounded text-center border no-print">
                        <small class="text-muted fw-bold d-block">Kampus</small>
                        <span>Universitas Yatsi Madani</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-box mt-3 page-break">
            <h5 class="text-primary mb-3">Aktivitas & Portofolio</h5>

            <form action="" method="get" class="row g-2 mb-3 no-print">
                <div class="col-9"><input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Cari aktivitas..." value="<?= esc($filters['search'] ?? '') ?>"></div>
                <div class="col-3"><button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Cari</button></div>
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
                            <?php $no = 1 + (($pager['current'] - 1) * 10); ?>
                            <?php foreach ($tugas as $t): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($t['waktu'])) ?></td>
                                    <td>
                                        <div class="fw-bold"><?= $t['nama'] ?></div>
                                        <span class="badge bg-light text-dark border"><?= $t['jenis'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($t['file'])): ?>
                                            <a href="<?= base_url('uploads/' . $t['file']) ?>" target="_blank">
                                                <img src="<?= base_url('uploads/' . $t['file']) ?>" style="height: 40px; width: auto; border-radius: 4px; border: 1px solid #ddd;">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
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

        <div class="text-center small text-muted mt-4 no-print">&copy; <?= date('Y') ?> Mahasiswa UYM</div>
    </div>

    <script>
        const nimToggle = document.getElementById('toggleNim');
        const nimContainer = document.getElementById('nim-container');

        nimToggle.addEventListener('change', function() {
            if (this.checked) {
                nimContainer.classList.add('hide-nim-print');
            } else {
                nimContainer.classList.remove('hide-nim-print');
            }
        });
    </script>
</body>

</html>