<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa - Siyama</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: none;
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }

        .login-header {
            background: #fff;
            padding: 30px 30px 10px;
            text-align: center;
        }

        .login-body {
            padding: 30px;
        }

        .form-control {
            background: #f4f7f6;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }

        .btn-login {
            background: #0d6efd;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        .logo-icon {
            font-size: 50px;
            color: #0d6efd;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center">
        <div class="card login-card animate__animated animate__fadeInUp">

            <div class="login-header">
                <i class="fas fa-university logo-icon"></i>
                <h4 class="fw-bold text-dark">Login Siyama</h4>
                <p class="text-muted small">Masuk untuk mengelola aktivitas</p>
            </div>

            <div class="login-body">

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger text-center small py-2 mb-3 rounded-3 border-0 bg-danger bg-opacity-10 text-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/process_login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary ms-1">NIM</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light rounded-start-3 ps-3"><i class="fas fa-id-card text-muted"></i></span>
                            <input type="text" name="nim" class="form-control mt-0 rounded-start-0" placeholder="Masukkan NIM" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary ms-1">PASSWORD</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light rounded-start-3 ps-3"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control mt-0 rounded-start-0" placeholder="Masukkan Password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-login mb-3 shadow">
                        Masuk Sekarang <i class="fas fa-arrow-right ms-2"></i>
                    </button>

                    <div class="text-center">
                        <a href="<?= base_url('/') ?>" class="text-decoration-none small text-muted">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke CV (Tamu)
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>