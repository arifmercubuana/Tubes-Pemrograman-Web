<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah User</h1>
    <a href="/admin/users" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah User</h6>
    </div>
    <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/admin/users/store" method="POST">
            <?= csrf_field() ?>

            <!-- Username -->
            <div class="form-group row">
                <label for="username" class="col-sm-3 col-form-label font-weight-bold">
                    Username <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Masukkan username..." value="<?= old('username') ?>"
                        minlength="3" maxlength="50" required>
                    <small class="form-text text-muted">Minimal 3 karakter, harus unik.</small>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div class="form-group row">
                <label for="name" class="col-sm-3 col-form-label font-weight-bold">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="name" name="name"
                        placeholder="Masukkan nama lengkap..." value="<?= old('name') ?>" required>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group row">
                <label for="password" class="col-sm-3 col-form-label font-weight-bold">
                    Password <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password..." required>
                    <small class="form-text text-muted">Minimal 6 karakter.</small>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group row">
                <label for="password_confirm" class="col-sm-3 col-form-label font-weight-bold">
                    Konfirmasi Password <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <input type="password" class="form-control" id="password_confirm"
                        name="password_confirm" placeholder="Ulangi password..." required>
                </div>
            </div>

            <!-- Role -->
            <div class="form-group row">
                <label for="role" class="col-sm-3 col-form-label font-weight-bold">
                    Role <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <select class="form-control" id="role" name="role" required>
                        <option value="user" <?= old('role') === 'user' ? 'selected' : '' ?>>
                            User (Biasa)
                        </option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>
                            Admin
                        </option>
                    </select>
                </div>
            </div>

            <!-- Tombol -->
            <div class="form-group row">
                <div class="col-sm-6 offset-sm-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <a href="/admin/users" class="btn btn-secondary ml-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>