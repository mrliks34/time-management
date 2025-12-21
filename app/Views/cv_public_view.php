<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Contoh Public CV - Mahasiswa UYM</title>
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
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-top: 20px;
        }

        .profile-img {
            object-fit: cover;
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        h5 {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        hr {
            margin: 1.5rem 0;
        }

        /* PITA CONTOH (KHUSUS PUBLIC) */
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

        @media (max-width: 768px) {
            .card-box {
                padding: 20px;
            }

            .profile-img {
                width: 90px;
                height: 90px;
            }

            .ribbon {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="ribbon">CONTOH</div>

    <div class="container mt-4">
        <div class="d-flex justify-content-end">
            <a href="<?= base_url('auth/login') ?>" class="btn btn-primary rounded-pill btn-sm fw-bold px-4 shadow">
                <i class="fas fa-sign-in-alt me-2"></i> Login Mahasiswa
            </a>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card-box">
                    <div class="text-center mb-3">
                        <img src="<?= $cv['foto'] ?>" class="rounded-circle mb-3 border profile-img" width="120" height="120">
                        <h2 class="fw-bold"><?= $cv['nama'] ?></h2>
                        <p class="text-primary fw-bold mb-1"><?= $cv['nim'] ?></p>
                        <p class="text-muted small mx-auto mb-2" style="max-width: 600px;"><?= $cv['deskripsi'] ?></p>

                        <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap small">
                            <span class="badge bg-light text-dark border"><i class="fas fa-envelope me-1"></i> <?= $cv['email'] ?></span>
                            <span class="badge bg-light text-dark border"><i class="fas fa-phone me-1"></i> <?= $cv['no_hp'] ?></span>
                            <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt me-1"></i> <?= $cv['alamat'] ?></span>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-7 border-end-md">
                            <h5 class="fw-bold text-primary"><i class="fas fa-graduation-cap me-2"></i> Pendidikan</h5>
                            <?php foreach ($cv['pendidikan'] as $edu): ?>
                                <div class="mb-3 ps-2 border-start border-3 border-primary">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0"><?= $edu['nama_sekolah'] ?></h6>
                                        <small class="text-muted fw-bold"><?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?></small>
                                    </div>
                                    <small class="text-dark d-block"><?= $edu['jenjang'] ?> • <?= $edu['jurusan'] ?></small>
                                </div>
                            <?php endforeach; ?>

                            <h5 class="fw-bold text-success mt-4"><i class="fas fa-briefcase me-2"></i> Pengalaman</h5>
                            <?php foreach ($cv['pengalaman'] as $exp): ?>
                                <div class="mb-3 ps-2 border-start border-3 border-success">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0"><?= $exp['posisi'] ?></h6>
                                        <small class="text-muted fw-bold"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></small>
                                    </div>
                                    <small class="text-dark d-block mb-1"><?= $exp['perusahaan'] ?></small>
                                    <p class="small text-muted mb-0 fst-italic">"<?= $exp['deskripsi'] ?>"</p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                            <h5 class="fw-bold text-info"><i class="fas fa-tools me-2"></i> Keahlian</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($cv['skill'] as $s): ?>
                                    <span class="badge bg-info bg-opacity-10 text-dark border border-info rounded-pill px-3 py-1 small"><?= $s['nama_skill'] ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-box mt-3">
                    <h5 class="fw-bold mb-3"><i class="fas fa-calendar-check me-2 text-primary"></i> Aktivitas (Contoh)</h5>
                    <form action="" method="get" class="row g-2 mb-3">
                        <div class="col-9"><input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="🔍 Cari..." value="<?= esc($filters['search'] ?? '') ?>"></div>
                        <div class="col-3"><button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Cari</button></div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle small">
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
                                        <td colspan="4" class="text-center py-3">Kosong.</td>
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
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['prev'] ? 'disabled' : '' ?>">Prev</a>
                            <span class="btn btn-sm btn-light border rounded-pill px-3"><?= $pager['current'] ?></span>
                            <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= !$pager['next'] ? 'disabled' : '' ?>">Next</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4 mb-5 text-muted small">
                    <p>Halaman ini adalah contoh publik. <a href="<?= base_url('auth/login') ?>">Login</a> untuk membuat CV Anda sendiri.</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>