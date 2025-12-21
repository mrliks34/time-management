<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            padding-bottom: 50px;
        }

        /* Bikin card lebih lebar dan compact */
        .card-box {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .form-control-sm,
        .form-select-sm {
            border-radius: 6px;
        }
    </style>
</head>

<body>
    <div class="container-fluid px-4 mt-4"> <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill mb-3"><i class="fas fa-arrow-left"></i> Dashboard</a>

        <div class="row">
            <div class="col-lg-3">
                <div class="card-box">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">👤 Biodata</h6>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success p-2 small"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
                        <div class="text-center mb-3">
                            <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle border mb-2" width="100" height="100" style="object-fit: cover;">
                            <input type="file" name="foto_upload" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2"><label class="small fw-bold">Nama Lengkap</label><input type="text" name="nama" class="form-control form-control-sm" value="<?= $cv['nama'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= $cv['email'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">No HP</label><input type="text" name="no_hp" class="form-control form-control-sm" value="<?= $cv['no_hp'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">Alamat</label><textarea name="alamat" class="form-control form-control-sm" rows="2"><?= $cv['alamat'] ?></textarea></div>
                        <div class="mb-3"><label class="small fw-bold">Deskripsi Singkat</label><textarea name="deskripsi" class="form-control form-control-sm" rows="3"><?= $cv['deskripsi'] ?></textarea></div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Simpan Biodata</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-9">

                <div class="card-box">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">🎓 Pendidikan</h6>
                    <?php foreach ($pendidikan as $edu): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded bg-light">
                            <div>
                                <span class="badge bg-secondary me-2"><?= $edu['jenjang'] ?></span>
                                <strong><?= $edu['nama_sekolah'] ?></strong>
                                <span class="small text-muted ms-2">(<?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?>)</span>
                                <div class="small text-muted ms-1"><?= $edu['jurusan'] ?></div>
                            </div>
                            <a href="<?= base_url('profil/delete_pendidikan/' . $edu['id']) ?>" class="text-danger p-2" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/add_pendidikan') ?>" method="post" class="mt-3 row g-2">
                        <div class="col-md-2">
                            <select name="jenjang" class="form-select form-select-sm" required>
                                <option value="" selected disabled>Jenjang</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="SMK">SMK</option>
                                <option value="D3">D3</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                        </div>
                        <div class="col-md-3"><input type="text" name="nama_sekolah" class="form-control form-control-sm" placeholder="Nama Sekolah/Kampus" required></div>
                        <div class="col-md-3"><input type="text" name="jurusan" class="form-control form-control-sm" placeholder="Jurusan"></div>
                        <div class="col-md-2"><input type="text" name="tahun_masuk" class="form-control form-control-sm" placeholder="Thn Masuk" required></div>
                        <div class="col-md-2"><input type="text" name="tahun_lulus" class="form-control form-control-sm" placeholder="Thn Lulus/Sekarang" required></div>
                        <div class="col-md-12 text-end"><button type="submit" class="btn btn-sm btn-success px-4"><i class="fas fa-plus me-1"></i> Tambah</button></div>
                    </form>
                </div>

                <div class="card-box">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">💼 Pengalaman Kerja / Organisasi</h6>

                    <?php foreach ($pengalaman as $exp): ?>
                        <div class="mb-2 p-2 border rounded bg-light position-relative">
                            <a href="<?= base_url('profil/delete_pengalaman/' . $exp['id']) ?>" class="text-danger position-absolute top-0 end-0 p-2" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            <div class="fw-bold"><?= $exp['posisi'] ?> <span class="fw-normal">at</span> <?= $exp['perusahaan'] ?></div>
                            <div class="small text-muted mb-1"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></div>
                            <p class="small mb-0 text-secondary fst-italic">"<?= $exp['deskripsi'] ?>"</p>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/add_pengalaman') ?>" method="post" class="mt-3 row g-2">
                        <div class="col-md-4"><input type="text" name="posisi" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></div>
                        <div class="col-md-4"><input type="text" name="perusahaan" class="form-control form-control-sm" placeholder="Perusahaan/Organisasi" required></div>
                        <div class="col-md-2"><input type="text" name="tahun_masuk" class="form-control form-control-sm" placeholder="Mulai"></div>
                        <div class="col-md-2"><input type="text" name="tahun_keluar" class="form-control form-control-sm" placeholder="Selesai"></div>
                        <div class="col-md-12"><textarea name="deskripsi" class="form-control form-control-sm" rows="2" placeholder="Deskripsi pekerjaan/tanggung jawab..."></textarea></div>
                        <div class="col-md-12 text-end"><button type="submit" class="btn btn-sm btn-success px-4"><i class="fas fa-plus me-1"></i> Tambah</button></div>
                    </form>
                </div>

                <div class="card-box">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">🛠️ Keahlian</h6>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php foreach ($skill as $s): ?>
                            <span class="badge bg-info text-dark border p-2">
                                <?= $s['nama_skill'] ?>
                                <a href="<?= base_url('profil/delete_skill/' . $s['id']) ?>" class="text-danger ms-2 text-decoration-none" onclick="return confirm('Hapus?')">×</a>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <form action="<?= base_url('profil/add_skill') ?>" method="post" class="row g-2">
                        <div class="col-md-10"><input type="text" name="nama_skill" class="form-control form-control-sm" placeholder="Contoh: HTML, Public Speaking, Desain Grafis" required></div>
                        <div class="col-md-2"><button type="submit" class="btn btn-sm btn-success w-100">Tambah</button></div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</body>

</html>