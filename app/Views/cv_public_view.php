<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Profile - Mahasiswa UYM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding-bottom: 50px;
        }

        .card-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 40px;
            margin-bottom: 30px;
            border: 1px solid #eee;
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
    </style>
</head>

<body>

    <div class="ribbon">CONTOH</div>

    <div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
        <a href="<?= base_url('auth/login') ?>" class="btn btn-primary rounded-pill px-4 shadow fw-bold">
            <i class="fas fa-sign-in-alt me-2"></i> Login Mahasiswa
        </a>
    </div>

    <div class="container mt-5">

        <div class="card-box">
            <div class="row">
                <div class="col-md-4 text-center border-end">
                    <img src="<?= $cv['foto'] ?>" class="rounded-circle mb-3 border border-3 border-white shadow-sm" width="120">
                    <h3 class="fw-bold mb-1"><?= $cv['nama'] ?></h3>
                    <p class="text-primary fw-bold"><?= $cv['nim'] ?></p>
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="badge bg-light text-dark border"><i class="fas fa-envelope"></i> Email</span>
                        <span class="badge bg-light text-dark border"><i class="fas fa-phone"></i> HP</span>
                    </div>
                </div>
                <div class="col-md-8 ps-md-4">
                    <h5 class="fw-bold text-primary border-bottom pb-2">Tentang Saya</h5>
                    <p class="text-muted"><?= $cv['tentang'] ?></p>

                    <h5 class="fw-bold text-primary border-bottom pb-2 mt-4">Pendidikan</h5>
                    <?php foreach ($cv['pendidikan'] as $edu): ?>
                        <div class="mb-2">
                            <strong><?= $edu['sekolah'] ?></strong> <span class="text-muted small">(<?= $edu['tahun'] ?>)</span>
                            <br><small><?= $edu['jurusan'] ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card-box">
            <h4 class="fw-bold mb-4"><i class="fas fa-calendar-check me-2 text-success"></i> Aktivitas Harian</h4>

            <form action="" method="get" class="row g-2 mb-4">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control rounded-pill" placeholder="🔍 Cari aktivitas..." value="<?= esc($filters['search'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <select name="filter" class="form-select rounded-pill" onchange="this.form.submit()">
                        <option value="ALL" <?= ($filters['filter'] == 'ALL') ? 'selected' : '' ?>>Semua Tipe</option>
                        <option value="Tugas Kuliah" <?= ($filters['filter'] == 'Tugas Kuliah') ? 'selected' : '' ?>>Tugas Kuliah</option>
                        <option value="Kegiatan Pribadi" <?= ($filters['filter'] == 'Kegiatan Pribadi') ? 'selected' : '' ?>>Kegiatan Pribadi</option>
                    </select>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Nama Aktivitas</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tugas)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1 + (($pager['current'] - 1) * 10); ?>
                            <?php foreach ($tugas as $t): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $t['waktu'] ?></td>
                                    <td class="fw-bold"><?= $t['nama'] ?></td>
                                    <td>
                                        <span class="badge <?= $t['keterangan'] == 'Tugas Kuliah' ? 'bg-primary' : 'bg-success' ?> bg-opacity-75">
                                            <?= $t['keterangan'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($pager['total'] > 1): ?>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <?php if ($pager['prev']): ?>
                        <a href="?page=<?= $pager['prev'] ?><?= $pager['params'] ?>" class="btn btn-outline-primary rounded-pill px-4">Prev</a>
                    <?php else: ?>
                        <button class="btn btn-light border rounded-pill px-4 text-muted" disabled>Prev</button>
                    <?php endif; ?>

                    <span class="btn btn-light border rounded-pill px-3">Hal <?= $pager['current'] ?></span>

                    <?php if ($pager['next']): ?>
                        <a href="?page=<?= $pager['next'] ?><?= $pager['params'] ?>" class="btn btn-outline-primary rounded-pill px-4">Next</a>
                    <?php else: ?>
                        <button class="btn btn-light border rounded-pill px-4 text-muted" disabled>Next</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>

    </div>

</body>

</html>