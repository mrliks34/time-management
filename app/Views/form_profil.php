<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil & Pendidikan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 50px;
        }

        /* --- UPDATE BIAR LEBAR DI PC & FIT DI HP --- */
        .main-wrapper {
            max-width: 1280px;
            /* Lebarin jadi 1280px atau 95% */
            margin: 30px auto;
            padding: 0 20px;
        }

        .form-card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
            background: white;
            height: 100%;
        }

        .img-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #0d6efd;
        }

        /* Tweaks buat Mobile Webview */
        @media (max-width: 768px) {
            .main-wrapper {
                margin-top: 10px;
                padding: 0 15px;
            }

            .form-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="main-wrapper">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard</a>
            <h4 class="fw-bold mb-0 d-none d-md-block">Pengaturan Profil</h4>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="form-card p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">👤 Biodata Diri</h5>

                    <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="text-center mb-4">
                            <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="img-preview mb-3" id="previewFoto">
                            <br>
                            <label class="btn btn-sm btn-light text-primary border shadow-sm rounded-pill px-3">
                                <i class="fas fa-camera me-1"></i> Ganti Foto
                                <input type="file" name="foto_upload" id="inputFoto" style="display: none;" onchange="previewImage()">
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                            <input type="text" name="nama" class="form-control bg-light border-0" value="<?= $cv['nama'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NO. HP / WA</label>
                            <input type="text" name="no_hp" class="form-control bg-light border-0" value="<?= $cv['no_hp'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">ALAMAT</label>
                            <textarea name="alamat" class="form-control bg-light border-0" rows="2"><?= $cv['alamat'] ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">DESKRIPSI (CV)</label>
                            <textarea name="deskripsi" class="form-control bg-light border-0" rows="4"><?= $cv['deskripsi'] ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">Simpan Biodata</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="form-card p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">🎓 Riwayat Pendidikan</h5>

                    <?php if (empty($pendidikan)): ?>
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 text-center small py-4">
                            <i class="fas fa-info-circle mb-2 fs-5 d-block"></i>
                            Belum ada data pendidikan. Yuk tambah sekarang!
                        </div>
                    <?php else: ?>
                        <div class="list-group mb-4 shadow-sm rounded-3 overflow-hidden border-0">
                            <?php foreach ($pendidikan as $p): ?>
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3 border-start-0 border-end-0 border-top-0 border-bottom">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark fs-5"><?= $p['nama_sekolah'] ?></h6>
                                        <div class="text-muted mb-1">
                                            <span class="badge bg-primary rounded-pill me-1"><?= $p['jenjang'] ?></span>
                                            <?= $p['jurusan'] ? '<span class="text-dark fw-bold">' . $p['jurusan'] . '</span>' : '' ?>
                                        </div>
                                        <div class="small fw-bold text-secondary">
                                            <i class="far fa-calendar-alt me-1"></i> <?= $p['tahun_masuk'] ?> - <?= $p['tahun_lulus'] ?>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-light text-warning border"
                                            onclick="editPendidikan('<?= $p['id'] ?>', '<?= $p['jenjang'] ?>', '<?= $p['nama_sekolah'] ?>', '<?= $p['jurusan'] ?>', '<?= $p['tahun_masuk'] ?>', '<?= $p['tahun_lulus'] ?>')"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('profil/delete_pendidikan/' . $p['id']) ?>" class="btn btn-light text-danger border" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="bg-light p-4 rounded-4 mt-4">
                        <h6 class="fw-bold text-primary mb-3" id="formTitle"><i class="fas fa-plus-circle me-1"></i> Tambah Pendidikan Baru</h6>

                        <form action="<?= base_url('profil/add_pendidikan') ?>" method="post" id="formPendidikan">
                            <?= csrf_field() ?>

                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-muted">JENJANG</label>
                                    <select name="jenjang" id="inputJenjang" class="form-select border-0 shadow-sm" required>
                                        <option value="">Pilih...</option>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA/SMK">SMA/SMK</option>
                                        <option value="D3">D3</option>
                                        <option value="S1">S1</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-muted">NAMA SEKOLAH / KAMPUS</label>
                                    <input type="text" name="nama_sekolah" id="inputSekolah" class="form-control border-0 shadow-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">JURUSAN (Opsional)</label>
                                    <input type="text" name="jurusan" id="inputJurusan" class="form-control border-0 shadow-sm">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">TAHUN MASUK</label>
                                    <input type="text" name="tahun_masuk" id="inputMasuk" class="form-control border-0 shadow-sm" placeholder="Contoh: 2023" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">TAHUN LULUS</label>
                                    <input type="text" name="tahun_lulus" id="inputLulus" class="form-control border-0 shadow-sm" placeholder="Contoh: Sekarang" required>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" id="btnSubmitPend" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm">
                                    <i class="fas fa-save me-1"></i> Simpan Data
                                </button>
                                <button type="button" id="btnCancelEdit" class="btn btn-link text-danger text-decoration-none fw-bold" style="display:none;" onclick="cancelEdit()">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        function previewImage() {
            const input = document.getElementById('inputFoto');
            const preview = document.getElementById('previewFoto');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function editPendidikan(id, jenjang, sekolah, jurusan, masuk, lulus) {
            document.getElementById('inputJenjang').value = jenjang;
            document.getElementById('inputSekolah').value = sekolah;
            document.getElementById('inputJurusan').value = jurusan;
            document.getElementById('inputMasuk').value = masuk;
            document.getElementById('inputLulus').value = lulus;

            document.getElementById('formTitle').innerHTML = "<i class='fas fa-edit me-1'></i> Edit Pendidikan";
            document.getElementById('formTitle').className = "fw-bold text-warning mb-3";
            document.getElementById('formPendidikan').action = "<?= base_url('profil/update_pendidikan/') ?>" + id;

            document.getElementById('btnSubmitPend').innerHTML = "<i class='fas fa-sync me-1'></i> Update";
            document.getElementById('btnSubmitPend').className = "btn btn-warning px-4 rounded-pill fw-bold text-white shadow-sm";
            document.getElementById('btnCancelEdit').style.display = "block";

            document.getElementById('formPendidikan').scrollIntoView({
                behavior: "smooth"
            });
        }

        function cancelEdit() {
            document.getElementById('formPendidikan').reset();
            document.getElementById('formPendidikan').action = "<?= base_url('profil/add_pendidikan') ?>";
            document.getElementById('formTitle').innerHTML = "<i class='fas fa-plus-circle me-1'></i> Tambah Pendidikan Baru";
            document.getElementById('formTitle').className = "fw-bold text-primary mb-3";
            document.getElementById('btnSubmitPend').innerHTML = "<i class='fas fa-save me-1'></i> Simpan Data";
            document.getElementById('btnSubmitPend').className = "btn btn-primary px-4 rounded-pill fw-bold shadow-sm";
            document.getElementById('btnCancelEdit').style.display = "none";
        }
    </script>

</body>

</html>