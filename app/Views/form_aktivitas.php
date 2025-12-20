<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Aktivitas</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: sans-serif;
        }

        .form-card {
            max-width: 600px;
            margin: 40px auto;
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card form-card p-4">

            <?php
            // Cek apakah ini mode EDIT atau TAMBAH?
            $isEdit = isset($aktivitas);
            $urlAction = $isEdit ? base_url('aktivitas/update/' . $aktivitas['id']) : base_url('aktivitas/store');
            $judul = $isEdit ? '✏️ Edit Aktivitas' : '📝 Tambah Aktivitas';
            $btnText = $isEdit ? 'Update Perubahan' : 'Simpan Kegiatan';
            $btnColor = $isEdit ? 'btn-warning text-white' : 'btn-primary';
            ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-light rounded-circle border"><i class="fas fa-arrow-left"></i></a>
                <h4 class="fw-bold mb-0"><?= $judul ?></h4>
                <div style="width: 38px;"></div>
            </div>

            <form action="<?= $urlAction ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NAMA KEGIATAN</label>
                    <input type="text" name="nama_aktivitas" class="form-control bg-light border-0 py-2"
                        value="<?= $isEdit ? $aktivitas['nama_aktivitas'] : '' ?>" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold text-muted">TANGGAL</label>
                        <input type="date" name="tanggal" class="form-control bg-light border-0 py-2"
                            value="<?= $isEdit ? $aktivitas['tanggal'] : '' ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold text-muted">JAM</label>
                        <input type="time" name="jam" class="form-control bg-light border-0 py-2"
                            value="<?= $isEdit ? $aktivitas['jam'] : '' ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">FOTO BUKTI</label>
                    <?php if ($isEdit && !empty($aktivitas['file_bukti'])): ?>
                        <div class="d-flex align-items-center mb-2 p-2 border rounded bg-light">
                            <img src="<?= $aktivitas['file_bukti'] ?>" width="50" height="50" class="rounded me-2 object-fit-cover">
                            <small class="text-muted">Foto saat ini (Biarkan kosong jika tidak diganti)</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="bukti_kegiatan" class="form-control bg-light border-0" accept="image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">KETERANGAN</label>
                    <textarea name="keterangan" class="form-control bg-light border-0" rows="3"><?= $isEdit ? $aktivitas['keterangan'] : '' ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn <?= $btnColor ?> btn-lg rounded-pill fw-bold shadow-sm">
                        <?= $btnText ?>
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>

</html>