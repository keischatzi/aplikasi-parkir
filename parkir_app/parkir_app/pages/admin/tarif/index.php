<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'tarif';
$page_title = 'Manajemen Tarif Parkir - Aplikasi Parkir';

// Handle delete
if (isset($_GET['delete'])) {
    $id_tarif = (int)$_GET['delete'];

    if (execute("DELETE FROM tb_tarif WHERE id_tarif=$id_tarif")) {
        log_aktivitas($_SESSION['id_user'], 'Menghapus tarif dengan ID ' . $id_tarif);
        redirect('index.php', 'Tarif berhasil dihapus!', 'success');
    } else {
        redirect('index.php', 'Gagal menghapus tarif!', 'error');
    }
}

// Get all tarif
$tarifs = query("SELECT * FROM tb_tarif ORDER BY jenis_kendaraan ASC");

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-tag"></i> Daftar Tarif Parkir
                    <a href="create.php" class="btn btn-light btn-sm float-end">
                        <i class="bi bi-plus"></i> Tambah Tarif
                    </a>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($tarifs)): ?>
                    <p class="text-muted text-center">Belum ada data tarif.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenis Kendaraan</th>
                                    <th>Tarif Per Jam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($tarifs as $tarif): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?= ucfirst($tarif['jenis_kendaraan']) ?>
                                            </span>
                                        </td>
                                        <td>Rp<?= number_format($tarif['tarif_per_jam'], 0, ',', '.') ?>/jam</td>
                                        <td>
                                            <a href="edit.php?id=<?= $tarif['id_tarif'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="javascript:void(0)" onclick="if(confirm('Yakin ingin menghapus?')) window.location='index.php?delete=<?= $tarif['id_tarif'] ?>'" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Hapus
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
