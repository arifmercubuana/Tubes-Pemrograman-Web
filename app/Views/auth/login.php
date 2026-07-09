<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Financial Tracker</title>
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
                                <i class="fas fa-wallet fa-3x text-primary mb-3"></i>
                                <h1 class="h3 text-gray-900 font-weight-bold">Financial Tracker</h1>
                                <p class="text-muted">Silakan login untuk melanjutkan</p>
                            </div>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <?= session()->getFlashdata('error') ?>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    <?= session()->getFlashdata('success') ?>
                                </div>
                            <?php endif; ?>

                            <form action="/login" method="POST">
                                <?= csrf_field() ?>

                                <div class="form-group">
                                    <label for="username" class="text-gray-800 font-weight-bold">Username</label>
                                    <input type="text" class="form-control form-control-user" id="username"
                                        name="username" placeholder="Masukkan username..."
                                        value="<?= old('username') ?>" required autofocus>
                                </div>

                                <div class="form-group">
                                    <label for="password" class="text-gray-800 font-weight-bold">Password</label>
                                    <input type="password" class="form-control form-control-user" id="password"
                                        name="password" placeholder="Masukkan password..." required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Login
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="/register">
                                    <i class="fas fa-user-plus mr-1"></i> Belum punya akun? Daftar di sini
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