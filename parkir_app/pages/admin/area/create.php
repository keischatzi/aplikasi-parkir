<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'area';
$page_title = 'Tambah Area Parkir - Aplikasi Parkir';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_area = escape_string($_POST['nama_area'] ?? '');
    $kapasitas = (int)($_POST['kapasitas'] ?? 0);

    // Validasi
    if (empty($nama_area) || $kapasitas <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $query = "INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi)
                  VALUES ('$nama_area', $kapasitas, 0)";

        if (execute($query)) {
            log_aktivitas($_SESSION['id_user'], 'Menambah area parkir baru: ' . $nama_area);
            redirect('index.php', 'Area parkir berhasil ditambahkan!', 'success');
        } else {
            $error = 'Gagal menambah area parkir!';
        }
    }
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-map-plus"></i> Tambah Area Parkir</h5>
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
                               placeholder="Contoh: Area A, Lantai 1, dll" required>
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas (Unit)</label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" min="1" required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>
