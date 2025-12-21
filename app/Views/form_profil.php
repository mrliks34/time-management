<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil & CV</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            padding-bottom: 50px;
        }

        .card-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill mb-3"><i class="fas fa-arrow-left"></i> Dashboard</a>
        <h3 class="fw-bold mb-4">Edit Profil & CV</h3>

        <div class="row">
            <div class="col-lg-4">
                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">👤 Biodata Diri</h5>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success p-2 small"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
                        <div class="text-center mb-3">
                            <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle border mb-2" width="100" height="100" style="object-fit: cover;">
                            <input type="file" name="foto_upload" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= $cv['nama'] ?>"></div>
                        <div class="mb-2"><label>Email</label><input type="email" name="email" class="form-control" value="<?= $cv['email'] ?>"></div>
                        <div class="mb-2"><label>No HP/WA</label><input type="text" name="no_hp" class="form-control" value="<?= $cv['no_hp'] ?>"></div>
                        <div class="mb-2"><label>Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= $cv['alamat'] ?></textarea></div>
                        <div class="mb-3"><label>Deskripsi Diri</label><textarea name="deskripsi" class="form-control" rows="3"><?= $cv['deskripsi'] ?></textarea></div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Biodata</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">🎓 Riwayat Pendidikan</h5>
                    <?php foreach ($pendidikan as $edu): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded bg-light">
                            <div>
                                <strong><?= $edu['nama_sekolah'] ?></strong> <span class="badge bg-secondary"><?= $edu['jenjang'] ?></span>
                                <div class="small text-muted"><?= $edu['jurusan'] ?> • <?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?></div>
                            </div>
                            <a href="<?= base_url('profil/delete_pendidikan/' . $edu['id']) ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/add_pendidikan') ?>" method="post" class="mt-3 row g-2">
                        <div class="col-md-2"><input type="text" name="jenjang" class="form-control form-control-sm" placeholder="Jenjang (SMK/S1)" required></div>
                        <div class="col-md-4"><input type="text" name="nama_sekolah" class="form-control form-control-sm" placeholder="Nama Sekolah/Kampus" required></div>
                        <div class="col-md-3"><input type="text" name="jurusan" class="form-control form-control-sm" placeholder="Jurusan"></div>
                        <div class="col-md-1"><input type="number" name="tahun_masuk" class="form-control form-control-sm" placeholder="Masuk" required></div>
                        <div class="col-md-1"><input type="number" name="tahun_lulus" class="form-control form-control-sm" placeholder="Lulus" required></div>
                        <div class="col-md-1"><button type="submit" class="btn btn-sm btn-success w-100"><i class="fas fa-plus"></i></button></div>
                    </form>
                </div>

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">💼 Pengalaman Kerja / Organisasi</h5>
                    <?php foreach ($pengalaman as $exp): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded bg-light">
                            <div>
                                <strong><?= $exp['posisi'] ?></strong> di <?= $exp['perusahaan'] ?>
                                <div class="small text-muted"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></div>
                            </div>
                            <a href="<?= base_url('profil/delete_pengalaman/' . $exp['id']) ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/add_pengalaman') ?>" method="post" class="mt-3 row g-2">
                        <div class="col-md-3"><input type="text" name="posisi" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></div>
                        <div class="col-md-3"><input type="text" name="perusahaan" class="form-control form-control-sm" placeholder="Perusahaan/Organisasi" required></div>
                        <div class="col-md-2"><input type="number" name="tahun_masuk" class="form-control form-control-sm" placeholder="Thn Masuk"></div>
                        <div class="col-md-2"><input type="text" name="tahun_keluar" class="form-control form-control-sm" placeholder="Thn Keluar"></div>
                        <div class="col-md-1"><input type="text" name="deskripsi" class="form-control form-control-sm" placeholder="Deskripsi" hidden></div>
                        <div class="col-md-1"><button type="submit" class="btn btn-sm btn-success w-100"><i class="fas fa-plus"></i></button></div>
                    </form>
                </div>

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">🛠️ Keahlian (Skill)</h5>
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