<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Kategori</h1>
    <a href="/category" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kategori</h6>
    </div>
    <div class="card-body">

        <!-- Tampilkan error validasi jika ada -->
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/category/store" method="POST">
            <?= csrf_field() ?>

            <!-- Nama Kategori -->
            <div class="form-group row">
                <label for="name" class="col-sm-3 col-form-label font-weight-bold">
                    Nama Kategori <span class="text-danger">*</span>
                </label>
                <div class="col-sm-6">
                    <input type="text"
                           class="form-control"
                           id="name"
                           name="name"
                           placeholder="Contoh: Gaji, Makan, Transportasi..."
                           value="<?= old('name') ?>"
                           required>
                </div>
            </div>

            <!-- Tipe -->
            <div class="form-group row">
                <label for="type" class="col-sm-3 col-form-label font-weight-bold">
                    Tipe <span class="text-danger">*</span>
                </label>
                <div class="col-sm-6">
                    <select class="form-control" id="type" name="type" required>
                        <option value="" disabled selected>-- Pilih Tipe --</option>
                        <option value="income"  <?= old('type') === 'income'  ? 'selected' : '' ?>>
                            Pemasukan (Income)
                        </option>
                        <option value="expense" <?= old('type') === 'expense' ? 'selected' : '' ?>>
                            Pengeluaran (Expense)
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
                    <a href="/category" class="btn btn-secondary ml-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>