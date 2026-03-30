<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'area';
$page_title = 'Edit Area Parkir - Aplikasi Parkir';

// Get area data
$id_area = (int)($_GET['id'] ?? 0);
if ($id_area === 0) {
    redirect('index.php', 'Area parkir tidak ditemukan!', 'error');
}

$area_data = query("SELECT * FROM tb_area_parkir WHERE id_area=$id_area");
if (empty($area_data)) {
    redirect('index.php', 'Area parkir tidak ditemukan!', 'error');
}

$area = $area_data[0];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_area = escape_string($_POST['nama_area'] ?? '');
    $kapasitas = (int)($_POST['kapasitas'] ?? 0);

    // Validasi
    if (empty($nama_area) || $kapasitas <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        if ($kapasitas < $area['terisi']) {
            $error = 'Kapasitas tidak boleh lebih kecil dari jumlah tempat yang terisi (' . $area['terisi'] . ')!';
        } else {
            $query = "UPDATE tb_area_parkir SET nama_area='$nama_area', kapasitas=$kapasitas WHERE id_area=$id_area";

            if (execute($query)) {
                log_aktivitas($_SESSION['id_user'], 'Mengubah area parkir: ' . $nama_area);
                redirect('index.php', 'Area parkir berhasil diubah!', 'success');
            } else {
                $error = 'Gagal mengubah area parkir!';
            }
        }
    }
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Area Parkir</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="nama_area" class="form-label">Nama Area</label>
                        <input type="text" class="form-control" id="nama_area" name="nama_area"
                               value="<?= htmlspecialchars($area['nama_area']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas (Unit)</label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas"
                               value="<?= $area['kapasitas'] ?>" min="1" required>
                    </div>

                    <div class="mb-3">
                        <div class="alert alert-info mb-0">
                            <small>
                                <strong>Informasi:</strong><br>
                                Tempat Terisi: <?= $area['terisi'] ?> unit<br>
                                Ketersediaan: <?= $area['kapasitas'] - $area['terisi'] ?> unit
                            </small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>
