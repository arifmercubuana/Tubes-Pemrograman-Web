<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Transaksi</h1>
    <a href="/transaction" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah Transaksi</h6>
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

        <form action="/transaction/store" method="POST">
            <?= csrf_field() ?>

            <!-- Tanggal -->
            <div class="form-group row">
                <label for="date" class="col-sm-3 col-form-label font-weight-bold">
                    Tanggal <span class="text-danger">*</span>
                </label>
                <div class="col-sm-4">
                    <input type="date"
                           class="form-control"
                           id="date"
                           name="date"
                           value="<?= old('date', date('Y-m-d')) ?>"
                           required>
                </div>
            </div>

            <!-- Kategori (Dropdown) -->
            <div class="form-group row">
                <label for="category_id" class="col-sm-3 col-form-label font-weight-bold">
                    Kategori <span class="text-danger">*</span>
                </label>
                <div class="col-sm-5">
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>

                        <!-- Kelompok Pemasukan -->
                        <optgroup label="💰 Pemasukan">
                            <?php foreach ($categories as $cat): ?>
                                <?php if ($cat['type'] === 'income'): ?>
                                    <option value="<?= $cat['id'] ?>"
                                        <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['name']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>

                        <!-- Kelompok Pengeluaran -->
                        <optgroup label="💸 Pengeluaran">
                            <?php foreach ($categories as $cat): ?>
                                <?php if ($cat['type'] === 'expense'): ?>
                                    <option value="<?= $cat['id'] ?>"
                                        <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['name']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
            </div>

            <!-- Jumlah -->
            <div class="form-group row">
                <label for="amount" class="col-sm-3 col-form-label font-weight-bold">
                    Jumlah (Rp) <span class="text-danger">*</span>
                </label>
                <div class="col-sm-4">
                    <input type="number"
                           class="form-control"
                           id="amount"
                           name="amount"
                           placeholder="Contoh: 50000"
                           value="<?= old('amount') ?>"
                           min="1"
                           step="any"
                           required>
                </div>
            </div>

            <!-- Keterangan -->
            <div class="form-group row">
                <label for="description" class="col-sm-3 col-form-label font-weight-bold">
                    Keterangan
                </label>
                <div class="col-sm-6">
                    <textarea class="form-control"
                              id="description"
                              name="description"
                              rows="3"
                              placeholder="Opsional..."><?= old('description') ?></textarea>
                </div>
            </div>

            <!-- Tombol -->
            <div class="form-group row">
                <div class="col-sm-6 offset-sm-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <a href="/transaction" class="btn btn-secondary ml-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>