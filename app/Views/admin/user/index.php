<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen User</h1>
    <a href="/admin/users/create" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah User
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users mr-1"></i> Daftar User
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="5%">ID</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th width="12%">Role</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $u['id'] ?></td>
                            <td><?= esc($u['username']) ?></td>
                            <td><?= esc($u['name']) ?></td>
                            <td>
                                <?php if (($u['role'] ?? 'user') === 'admin'): ?>
                                    <span class="badge badge-danger">
                                        <i class="fas fa-shield-alt mr-1"></i>Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-info">
                                        <i class="fas fa-user mr-1"></i>User
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/admin/users/edit/<?= $u['id'] ?>"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <?php if ($u['id'] != session()->get('user_id')): ?>
                                <a href="/admin/users/delete/<?= $u['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Yakin ingin menghapus user '<?= esc($u['username']) ?>'? Semua data terkait juga akan terhapus!">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada user.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>