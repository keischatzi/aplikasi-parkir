<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'area';
$page_title = 'Manajemen Area Parkir - Aplikasi Parkir';

// Handle delete
if (isset($_GET['delete'])) {
    $id_area = (int)$_GET['delete'];

    if (execute("DELETE FROM tb_area_parkir WHERE id_area=$id_area")) {
        log_aktivitas($_SESSION['id_user'], 'Menghapus area parkir dengan ID ' . $id_area);
        redirect('index.php', 'Area parkir berhasil dihapus!', 'success');
    } else {
        redirect('index.php', 'Gagal menghapus area parkir!', 'error');
    }
}

// Get all area
$areas = query("SELECT * FROM tb_area_parkir ORDER BY id_area ASC");

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-map"></i> Daftar Area Parkir
                    <a href="create.php" class="btn btn-light btn-sm float-end">
                        <i class="bi bi-plus"></i> Tambah Area
                    </a>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($areas)): ?>
                    <p class="text-muted text-center">Belum ada data area parkir.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Area</th>
                                    <th>Kapasitas</th>
                                    <th>Terisi</th>
                                    <th>Ketersediaan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($areas as $area): ?>
                                    <?php
                                    $kapasitas = $area['kapasitas'];
                                    $terisi = $area['terisi'];
                                    $ketersediaan = $kapasitas - $terisi;
                                    $persentase = ($terisi / $kapasitas) * 100;
                                    $status_class = $persentase >= 100 ? 'danger' : ($persentase >= 80 ? 'warning' : 'success');
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($area['nama_area']) ?></td>
                                        <td><?= $kapasitas ?> unit</td>
                                        <td><?= $terisi ?> unit</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-<?= $status_class ?>" role="progressbar"
                                                     style="width: <?= min($persentase, 100) ?>%"
                                                     aria-valuenow="<?= $persentase ?>" aria-valuemin="0" aria-valuemax="100">
                                                    <?= $ketersediaan ?> slot
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?= $area['id_area'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="javascript:void(0)" onclick="if(confirm('Yakin ingin menghapus?')) window.location='index.php?delete=<?= $area['id_area'] ?>'" class="btn btn-sm btn-danger">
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
