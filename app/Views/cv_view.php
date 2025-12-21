<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Curriculum Vitae - <?= $cv['nama'] ?? 'Mahasiswa' ?></title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 50px;
        }

        .card-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 40px;
            margin-top: 20px;
        }

        @media print {
            body {
                bg: white;
            }

            .no-print {
                display: none;
            }

            .card-box {
                shadow: none;
                border: none;
                padding: 0;
            }

            .page-break {
                page-break-before: always;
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

            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4 no-print">
        <div class="d-flex justify-content-between">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary rounded-pill fw-bold">Dashboard</a>
            <button onclick="window.print()" class="btn btn-primary rounded-pill fw-bold">Cetak PDF</button>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card-box">
                    <div class="text-center mb-4">
                        <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle mb-3 border profile-img" width="130" height="130" style="object-fit: cover;">
                        <h2 class="fw-bold"><?= $cv['nama'] ?></h2>
                        <p class="text-primary fw-bold"><?= $cv['nim'] ?></p>
                        <p class="text-muted small mx-auto" style="max-width: 600px;"><?= $cv['deskripsi'] ?? $cv['tentang'] ?? '-' ?></p>
                        <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                            <?php if (!empty($cv['email'])): ?><span class="badge bg-light text-dark border"><i class="fas fa-envelope"></i> <?= $cv['email'] ?></span><?php endif; ?>
                            <?php if (!empty($cv['no_hp'])): ?><span class="badge bg-light text-dark border"><i class="fas fa-phone"></i> <?= $cv['no_hp'] ?></span><?php endif; ?>
                        </div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-md-7 border-end-md">
                            <h5 class="fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i> Pendidikan</h5>
                            <?php if (!empty($cv['pendidikan'])): foreach ($cv['pendidikan'] as $edu): ?>
                                    <div class="mb-3 ps-2 border-start border-3 border-primary">
                                        <h6 class="fw-bold mb-0"><?= $edu['nama_sekolah'] ?></h6>
                                        <small class="text-muted d-block">
                                            <?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?> </small>
                                        <small class="text-dark"><?= $edu['jurusan'] ?></small>
                                    </div>
                            <?php endforeach;
                            else: echo '<p class="text-muted small">Belum ada data.</p>';
                            endif; ?>

                            <h5 class="fw-bold text-success mt-4 mb-3"><i class="fas fa-briefcase me-2"></i> Pengalaman</h5>
                            <?php if (!empty($cv['pengalaman'])): foreach ($cv['pengalaman'] as $exp): ?>
                                    <div class="mb-3 ps-2 border-start border-3 border-success">
                                        <h6 class="fw-bold mb-0"><?= $exp['posisi'] ?></h6>
                                        <small class="text-muted d-block"><?= $exp['perusahaan'] ?> (<?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?>)</small>
                                    </div>
                            <?php endforeach;
                            else: echo '<p class="text-muted small">Belum ada data.</p>';
                            endif; ?>
                        </div>

                        <div class="col-md-5 ps-md-4">
                            <h5 class="fw-bold text-info mb-3"><i class="fas fa-tools me-2"></i> Keahlian</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php if (!empty($cv['skill'])): foreach ($cv['skill'] as $s): ?>
                                        <span class="badge bg-info bg-opacity-10 text-dark border border-info rounded-pill px-3 py-2"><?= $s['nama_skill'] ?></span>
                                <?php endforeach;
                                else: echo '<p class="text-muted small">Belum ada skill.</p>';
                                endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-box mt-4 page-break">
                    <h4 class="fw-bold mb-4"><i class="fas fa-calendar-check me-2 text-primary"></i> Aktivitas Saya</h4>
                    <form action="" method="get" class="row g-2 mb-4 no-print">
                        <div class="col-10"><input type="text" name="search" class="form-control rounded-pill" placeholder="🔍 Cari aktivitas..." value="<?= esc($filters['search'] ?? '') ?>"></div>
                        <div class="col-2"><button type="submit" class="btn btn-primary w-100 rounded-pill">Cari</button></div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Waktu</th>
                                    <th>Aktivitas</th>
                                    <th>Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tugas)): ?><tr>
                                        <td colspan="4" class="text-center py-4">Kosong.</td>
                                    </tr><?php else: ?>
                                    <?php $no = 1 + (($pager['current'] - 1) * 10); ?>
                                    <?php foreach ($tugas as $t): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $t['waktu'] ?></td>
                                            <td class="fw-bold"><?= $t['nama'] ?></td>
                                            <td><span class="badge bg-primary bg-opacity-75"><?= $t['jenis'] ?></span></td>
                                        </tr>
                                <?php endforeach;
                                        endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($pager['total'] > 1): ?>
                        <div class="d-flex justify-content-center gap-2 mt-4 no-print">
                            <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['prev'] ? 'disabled' : '' ?>">Prev</a>
                            <span class="btn btn-sm btn-light border rounded-pill px-3"><?= $pager['current'] ?></span>
                            <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['next'] ? 'disabled' : '' ?>">Next</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>