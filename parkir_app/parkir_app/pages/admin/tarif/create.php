<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'tarif';
$page_title = 'Tambah Tarif - Aplikasi Parkir';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_kendaraan = escape_string($_POST['jenis_kendaraan'] ?? '');
    $tarif_per_jam = (int)($_POST['tarif_per_jam'] ?? 0);

    // Validasi
    if (empty($jenis_kendaraan) || $tarif_per_jam <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        // Check duplicate jenis kendaraan
        $check = query("SELECT id_tarif FROM tb_tarif WHERE jenis_kendaraan='$jenis_kendaraan'");
        if (!empty($check)) {
            $error = 'Jenis kendaraan ini sudah memiliki tarif!';
        } else {
            $query = "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam)
                      VALUES ('$jenis_kendaraan', $tarif_per_jam)";

            if (execute($query)) {
                log_aktivitas($_SESSION['id_user'], 'Menambah tarif baru untuk ' . $jenis_kendaraan);
                redirect('index.php', 'Tarif berhasil ditambahkan!', 'success');
            } else {
                $error = 'Gagal menambah tarif!';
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
                <h5 class="mb-0"><i class="bi bi-tag-plus"></i> Tambah Tarif</h5>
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
                        <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="motor">Motor</option>
                            <option value="mobil">Mobil</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tarif_per_jam" class="form-label">Tarif Per Jam (Rp)</label>
                        <input type="number" class="form-control" id="tarif_per_jam" name="tarif_per_jam" min="1000" required>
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
