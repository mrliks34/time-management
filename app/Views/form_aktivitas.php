<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aktivitas Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }

        .form-card {
            max-width: 500px;
            margin: 50px auto;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card form-card p-4">
            <h4 class="fw-bold mb-4 text-center">📝 Tambah Tugas Manual</h4>

            <form action="<?= base_url('aktivitas/store') ?>" method="post">

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">NAMA KEGIATAN</label>
                    <input type="text" name="nama_aktivitas" class="form-control form-control-lg bg-light border-0" placeholder="Contoh: Rapat Hima" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small fw-bold">TANGGAL</label>
                        <input type="date" name="tanggal" class="form-control bg-light border-0" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small fw-bold">JAM</label>
                        <input type="time" name="jam" class="form-control bg-light border-0" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">KETERANGAN (OPSIONAL)</label>
                    <textarea name="keterangan" class="form-control bg-light border-0" rows="3" placeholder="Catatan tambahan..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">Simpan Kegiatan</button>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-light btn-lg rounded-pill text-muted">Batal</a>
                </div>

            </form>
        </div>
    </div>

</body>

</html>