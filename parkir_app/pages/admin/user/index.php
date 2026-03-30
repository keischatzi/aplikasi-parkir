<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'user';
$page_title = 'Manajemen User - Aplikasi Parkir';

// Handle nonaktif
if (isset($_GET['nonaktif'])) {
    $id_user = (int)$_GET['nonaktif'];

    if (execute("UPDATE tb_user SET status_aktif = 0 WHERE id_user=$id_user")) {
        log_aktivitas($_SESSION['id_user'], 'Menonaktifkan user dengan ID ' . $id_user);
        redirect('index.php', 'User berhasil dinonaktifkan!', 'success');
    } else {
        redirect('index.php', 'Gagal menonaktifkan user!', 'error');
    }
}

// Get all users
$users = query("SELECT * FROM tb_user ORDER BY id_user DESC");

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-people"></i> Daftar User
                    <a href="create.php" class="btn btn-light btn-sm float-end">
                        <i class="bi bi-plus"></i> Tambah User
                    </a>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($users)): ?>
                    <p class="text-muted text-center">Belum ada data user.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                        <td><?= htmlspecialchars($user['username']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'petugas' ? 'primary' : 'success') ?>">
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user['status_aktif']): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?= $user['id_user'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="javascript:void(0)" 
                                               onclick="if(confirm('Yakin ingin menonaktifkan user ini?')) window.location='index.php?nonaktif=<?= $user['id_user'] ?>'" 
                                               class="btn btn-sm btn-danger">
                                                <i class="bi bi-person-x"></i> Nonaktifkan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>