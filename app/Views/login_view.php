<!DOCTYPE html>
<html>

<head>
    <title>Login Portal</title>
</head>

<body>
    <h2>Login Mahasiswa</h2>
    <?php if (session()->getFlashdata('error')): ?>
        <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form action="<?= base_url('auth/process_login') ?>" method="post">
        <input type="text" name="nim" placeholder="NIM" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">LOGIN</button>
    </form>
</body>

</html>