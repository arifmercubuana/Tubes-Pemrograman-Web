<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Riwayat Transaksi</h1>
    <a href="/transaction/create" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Transaksi
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-exchange-alt mr-1"></i> Daftar Transaksi
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tanggal</th>
                        <th>Kategori</th>
                        <th width="12%">Tipe</th>
                        <th width="18%" class="text-right">Jumlah</th>
                        <th>Keterangan</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transactions)): ?>
                        <?php foreach ($transactions as $i => $trx): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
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
                                <?= $trx['category_type'] === 'income' ? '+' : '-' ?>
                                Rp <?= number_format($trx['amount'], 0, ',', '.') ?>
                            </td>
                            <td><?= esc($trx['description'] ?? '-') ?></td>
                            <td class="text-center">
                                <a href="/transaction/edit/<?= $trx['id'] ?>"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/transaction/delete/<?= $trx['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Yakin ingin menghapus transaksi ini?">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada transaksi.
                                <a href="/transaction/create">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>