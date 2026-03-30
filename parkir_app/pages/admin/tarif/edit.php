<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'tarif';
$page_title = 'Edit Tarif - Aplikasi Parkir';

// Get tarif data
$id_tarif = (int)($_GET['id'] ?? 0);
if ($id_tarif === 0) {
    redirect('index.php', 'Tarif tidak ditemukan!', 'error');
}

$tarif_data = query("SELECT * FROM tb_tarif WHERE id_tarif=$id_tarif");
if (empty($tarif_data)) {
    redirect('index.php', 'Tarif tidak ditemukan!', 'error');
}

$tarif = $tarif_data[0];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tarif_per_jam = (int)($_POST['tarif_per_jam'] ?? 0);

    // Validasi
    if ($tarif_per_jam <= 0) {
        $error = 'Tarif harus lebih dari 0!';
    } else {
        $query = "UPDATE tb_tarif SET tarif_per_jam=$tarif_per_jam WHERE id_tarif=$id_tarif";

        if (execute($query)) {
            log_aktivitas($_SESSION['id_user'], 'Mengubah tarif: ' . $tarif['jenis_kendaraan']);
            redirect('index.php', 'Tarif berhasil diubah!', 'success');
        } else {
            $error = 'Gagal mengubah tarif!';
        }
    }
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Tarif</h5>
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
                        <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                        <input type="text" class="form-control" id="jenis_kendaraan"
                               value="<?= ucfirst(htmlspecialchars($tarif['jenis_kendaraan'])) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="tarif_per_jam" class="form-label">Tarif Per Jam (Rp)</label>
                        <input type="number" class="form-control" id="tarif_per_jam" name="tarif_per_jam"
                               value="<?= $tarif['tarif_per_jam'] ?>" min="1000" required>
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
