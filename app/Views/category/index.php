<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Master Kategori</h1>
    <a href="/category/create" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-tags mr-1"></i> Daftar Kategori
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th width="15%">Tipe</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $i => $cat): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($cat['name']) ?></td>
                            <td>
                                <?php if ($cat['type'] === 'income'): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-arrow-up mr-1"></i>Pemasukan
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger">
                                        <i class="fas fa-arrow-down mr-1"></i>Pengeluaran
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/category/edit/<?= $cat['id'] ?>"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="/category/delete/<?= $cat['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Hapus kategori '<?= esc($cat['name']) ?>'? Semua transaksi terkait juga akan terhapus!">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada kategori.
                                <a href="/category/create">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>