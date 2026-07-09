<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register | Financial Tracker</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,700" rel="stylesheet">
    <link href="<?= base_url('css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                                <h1 class="h3 text-gray-900 font-weight-bold">Buat Akun Baru</h1>
                                <p class="text-muted">Daftar untuk mulai mencatat keuangan Anda</p>
                            </div>

                            <?php if (session()->getFlashdata('errors')): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                            <li><?= esc($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form action="/register" method="POST">
                                <?= csrf_field() ?>

                                <div class="form-group">
                                    <label for="username" class="text-gray-800 font-weight-bold">Username</label>
                                    <input type="text" class="form-control form-control-user" id="username"
                                        name="username" placeholder="Masukkan username..."
                                        value="<?= old('username') ?>" required autofocus>
                                    <small class="form-text text-muted">Minimal 3 karakter, harus unik.</small>
                                </div>

                                <div class="form-group">
                                    <label for="name" class="text-gray-800 font-weight-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control form-control-user" id="name"
                                        name="name" placeholder="Masukkan nama lengkap..."
                                        value="<?= old('name') ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="password" class="text-gray-800 font-weight-bold">Password</label>
                                    <input type="password" class="form-control form-control-user" id="password"
                                        name="password" placeholder="Masukkan password..." required>
                                    <small class="form-text text-muted">Minimal 6 karakter.</small>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirm" class="text-gray-800 font-weight-bold">Konfirmasi Password</label>
                                    <input type="password" class="form-control form-control-user" id="password_confirm"
                                        name="password_confirm" placeholder="Ulangi password..." required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    <i class="fas fa-user-plus mr-1"></i> Daftar
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="/login">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Sudah punya akun? Login di sini
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>