<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Kartu Ringkasan Keuangan -->
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pemasukan</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format($total_income, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-circle-up fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Pengeluaran</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format($total_expense, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-circle-down fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-<?= $balance >= 0 ? 'primary' : 'warning' ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $balance >= 0 ? 'primary' : 'warning' ?> text-uppercase mb-1">
                            Saldo Saat Ini
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format($balance, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-<?= $balance >= 0 ? 'primary' : 'warning' ?>"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Terbaru -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-history mr-1"></i> Transaksi Terbaru
        </h6>
        <a href="/transaction" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th class="text-right">Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_transactions)): ?>
                        <?php foreach ($recent_transactions as $trx): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($trx['date'])) ?></td>
                            <td><?= esc($trx['category_name']) ?></td>
                            <td>
                                <?php if ($trx['category_type'] === 'income'): ?>
                                    <span class="badge badge-success">Pemasukan</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Pengeluaran</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right font-weight-bold
                                <?= $trx['category_type'] === 'income' ? 'text-success' : 'text-danger' ?>">
                                Rp <?= number_format($trx['amount'], 0, ',', '.') ?>
                            </td>
                            <td><?= esc($trx['description'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada transaksi. <a href="/transaction/create">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>