<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modul Buku</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 15px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 fw-bold text-primary">Login Modul Buku</h3>

                
                <?php if (session()->get('success')) : ?>
                    <div class="alert alert-success py-2" role="alert">
                        <?= session()->get('success') ?>
                    </div>
                <?php endif ?>

            
                <?php if (session()->get('error')) : ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <?= session()->get('error') ?>
                    </div>
                <?php endif ?>

                <form action="/login" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="Masukkan email Anda" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Login</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Kembali ke <a href="<?= base_url('/') ?>" class="text-decoration-none">Beranda Buku</a></small>
                </div>
            </div>
        </div>
    </div>

</body>
</html>