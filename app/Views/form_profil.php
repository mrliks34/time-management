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
            padding-bottom: 80px;
        }

        .card-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
    </style>
</head>

<body>
    <div class="container-fluid px-4 mt-4">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill mb-3"><i class="fas fa-arrow-left"></i> Dashboard</a>

        <div class="row">
            <div class="col-lg-4">
                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">👤 Biodata</h5>
                    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success p-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>

                    <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
                        <div class="text-center mb-3">
                            <img src="<?= session()->get('foto') ?? $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($cv['nama']) ?>" class="rounded-circle border mb-3" width="100" height="100" style="object-fit: cover;">
                            <input type="file" name="foto_upload" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2"><label class="small fw-bold">Nama Lengkap</label><input type="text" name="nama" class="form-control form-control-sm" value="<?= $cv['nama'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= $cv['email'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">No HP</label><input type="text" name="no_hp" class="form-control form-control-sm" value="<?= $cv['no_hp'] ?>"></div>
                        <div class="mb-2"><label class="small fw-bold">Alamat</label><textarea name="alamat" class="form-control form-control-sm" rows="2"><?= $cv['alamat'] ?></textarea></div>
                        <div class="mb-3"><label class="small fw-bold">Deskripsi</label><textarea name="deskripsi" class="form-control form-control-sm" rows="3"><?= $cv['deskripsi'] ?></textarea></div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Biodata</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">🎓 Pendidikan</h5>
                    <?php foreach ($pendidikan as $edu): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded bg-light">
                            <div style="width: 85%;">
                                <span class="badge bg-secondary me-1"><?= $edu['jenjang'] ?></span>
                                <strong><?= $edu['nama_sekolah'] ?></strong>
                                <div class="small text-muted"><?= $edu['jurusan'] ?> • <?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?></div>
                                <?php if (!empty($edu['deskripsi'])): ?>
                                    <p class="small text-primary fst-italic mb-0 mt-1">"<?= $edu['deskripsi'] ?>"</p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button onclick="editPendidikan(
                                    '<?= $edu['id'] ?>', '<?= $edu['jenjang'] ?>', '<?= esc($edu['nama_sekolah']) ?>', 
                                    '<?= esc($edu['jurusan']) ?>', '<?= $edu['tahun_masuk'] ?>', '<?= $edu['tahun_lulus'] ?>',
                                    '<?= esc($edu['deskripsi'] ?? '') ?>'
                                )" class="btn btn-sm btn-warning action-btn text-white me-1"><i class="fas fa-pencil-alt small"></i></button>

                                <a href="<?= base_url('profil/delete_pendidikan/' . $edu['id']) ?>" class="btn btn-sm btn-danger action-btn" onclick="return confirm('Hapus?')"><i class="fas fa-trash small"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/save_pendidikan') ?>" method="post" class="mt-4 row g-2 p-3 border border-primary border-opacity-25 rounded bg-primary bg-opacity-10">
                        <input type="hidden" name="id_pendidikan" id="id_pendidikan">
                        <div class="col-12"><small class="fw-bold text-primary" id="judul-form-pendidikan">Tambah Pendidikan Baru</small></div>

                        <div class="col-md-2">
                            <select name="jenjang" id="jenjang" class="form-select form-select-sm" required>
                                <option value="" disabled selected>Jenjang</option>
                                <?php foreach (['SD', 'SMP', 'SMA', 'SMK', 'D3', 'S1', 'S2', 'S3'] as $j): ?><option value="<?= $j ?>"><?= $j ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control form-control-sm" placeholder="Nama Sekolah/Kampus" required></div>
                        <div class="col-md-3"><input type="text" name="jurusan" id="jurusan" class="form-control form-control-sm" placeholder="Jurusan (Opsional)"></div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <input type="text" name="tahun_masuk" id="tahun_masuk" class="form-control" placeholder="Mulai">
                                <span class="input-group-text">-</span>
                                <input type="text" name="tahun_lulus" id="tahun_lulus" class="form-control" placeholder="Lulus">
                            </div>
                        </div>
                        <div class="col-12">
                            <textarea name="deskripsi" id="deskripsi_edu" class="form-control form-control-sm" rows="2" placeholder="Deskripsi: Prestasi, Judul Skripsi, Organisasi Sekolah..."></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="button" onclick="resetPendidikan()" class="btn btn-sm btn-light me-1">Batal</button>
                            <button type="submit" class="btn btn-sm btn-primary px-4">Simpan</button>
                        </div>
                    </form>
                </div>

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">💼 Pengalaman Kerja / Organisasi</h5>
                    <?php foreach ($pengalaman as $exp): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded bg-light">
                            <div style="width: 85%;">
                                <div class="fw-bold"><?= $exp['posisi'] ?> <span class="fw-normal text-muted">at</span> <?= $exp['perusahaan'] ?></div>
                                <div class="small text-muted mb-1"><?= $exp['tahun_masuk'] ?> - <?= $exp['tahun_keluar'] ?></div>
                                <p class="small mb-0 text-secondary fst-italic text-truncate"><?= $exp['deskripsi'] ?></p>
                            </div>
                            <div>
                                <button onclick="editPengalaman(
                                    '<?= $exp['id'] ?>', '<?= esc($exp['posisi']) ?>', '<?= esc($exp['perusahaan']) ?>', 
                                    '<?= $exp['tahun_masuk'] ?>', '<?= $exp['tahun_keluar'] ?>', '<?= esc($exp['deskripsi']) ?>'
                                )" class="btn btn-sm btn-warning action-btn text-white me-1"><i class="fas fa-pencil-alt small"></i></button>

                                <a href="<?= base_url('profil/delete_pengalaman/' . $exp['id']) ?>" class="btn btn-sm btn-danger action-btn" onclick="return confirm('Hapus?')"><i class="fas fa-trash small"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <form action="<?= base_url('profil/save_pengalaman') ?>" method="post" class="mt-4 row g-2 p-3 border border-success border-opacity-25 rounded bg-success bg-opacity-10">
                        <input type="hidden" name="id_pengalaman" id="id_pengalaman">
                        <div class="col-12"><small class="fw-bold text-success" id="judul-form-pengalaman">Tambah Pengalaman / Organisasi</small></div>
                        <div class="col-md-6"><input type="text" name="posisi" id="posisi" class="form-control form-control-sm" placeholder="Posisi / Jabatan" required></div>
                        <div class="col-md-6"><input type="text" name="perusahaan" id="perusahaan" class="form-control form-control-sm" placeholder="Perusahaan / Nama Organisasi" required></div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <input type="text" name="tahun_masuk" id="tahun_masuk_exp" class="form-control" placeholder="Mulai">
                                <span class="input-group-text">-</span>
                                <input type="text" name="tahun_keluar" id="tahun_keluar_exp" class="form-control" placeholder="Selesai">
                            </div>
                        </div>
                        <div class="col-md-8"><textarea name="deskripsi" id="deskripsi" class="form-control form-control-sm" rows="1" placeholder="Deskripsi Singkat..."></textarea></div>
                        <div class="col-12 text-end">
                            <button type="button" onclick="resetPengalaman()" class="btn btn-sm btn-light me-1">Batal</button>
                            <button type="submit" class="btn btn-sm btn-success px-4">Simpan</button>
                        </div>
                    </form>
                </div>

                <div class="card-box">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">🛠️ Skill</h5>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php foreach ($skill as $s): ?>
                            <span class="badge bg-info text-dark border p-2">
                                <?= $s['nama_skill'] ?>
                                <a href="<?= base_url('profil/delete_skill/' . $s['id']) ?>" class="text-danger ms-2 text-decoration-none" onclick="return confirm('Hapus?')">×</a>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <form action="<?= base_url('profil/add_skill') ?>" method="post" class="row g-2">
                        <div class="col-md-10"><input type="text" name="nama_skill" class="form-control form-control-sm" placeholder="Nama Skill" required></div>
                        <div class="col-md-2"><button type="submit" class="btn btn-sm btn-info w-100">Tambah</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // EDIT PENDIDIKAN (Sekarang handle deskripsi)
        function editPendidikan(id, jenjang, nama, jurusan, masuk, lulus, deskripsi) {
            document.getElementById('id_pendidikan').value = id;
            document.getElementById('jenjang').value = jenjang;
            document.getElementById('nama_sekolah').value = nama;
            document.getElementById('jurusan').value = jurusan;
            document.getElementById('tahun_masuk').value = masuk;
            document.getElementById('tahun_lulus').value = lulus;
            document.getElementById('deskripsi_edu').value = deskripsi; // MASUKIN DESKRIPSI
            document.getElementById('judul-form-pendidikan').innerText = "Edit Data Pendidikan";
            document.getElementById('nama_sekolah').focus();
        }

        function resetPendidikan() {
            document.getElementById('id_pendidikan').value = '';
            document.querySelector('[action*="save_pendidikan"]').reset();
            document.getElementById('judul-form-pendidikan').innerText = "Tambah Pendidikan Baru";
        }

        function editPengalaman(id, posisi, perusahaan, masuk, keluar, desk) {
            document.getElementById('id_pengalaman').value = id;
            document.getElementById('posisi').value = posisi;
            document.getElementById('perusahaan').value = perusahaan;
            document.getElementById('tahun_masuk_exp').value = masuk;
            document.getElementById('tahun_keluar_exp').value = keluar;
            document.getElementById('deskripsi').value = desk;
            document.getElementById('judul-form-pengalaman').innerText = "Edit Pengalaman";
            document.getElementById('posisi').focus();
        }

        function resetPengalaman() {
            document.getElementById('id_pengalaman').value = '';
            document.querySelector('[action*="save_pengalaman"]').reset();
            document.getElementById('judul-form-pengalaman').innerText = "Tambah Pengalaman / Organisasi";
        }
    </script>
</body>

</html>