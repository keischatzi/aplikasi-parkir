<?php
require_once '../../../helpers/session.php';
require_role('petugas');

$page = 'transaksi_masuk';
$page_title = 'Input Kendaraan Masuk - Aplikasi Parkir';

// Get data untuk dropdown
$areas = query("SELECT * FROM tb_area_parkir WHERE terisi < kapasitas ORDER BY nama_area");
$jenis_kendaraan = ['motor' => 'Motor', 'mobil' => 'Mobil', 'lainnya' => 'Lainnya'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat_nomor = escape_string($_POST['plat_nomor'] ?? '');
    $jenis_kendaraan_input = escape_string($_POST['jenis_kendaraan'] ?? '');
    $id_area = (int)($_POST['id_area'] ?? 0);
    $warna = escape_string($_POST['warna'] ?? '');
    $pemilik = escape_string($_POST['pemilik'] ?? '');

    // Validasi input
    if (empty($plat_nomor) || empty($jenis_kendaraan_input) || $id_area <= 0) {
        $error = 'Semua field harus diisi!';
    } else {
        // Cek apakah plat sudah ada dan masih parkir
        $existing = query("SELECT * FROM tb_transaksi WHERE id_kendaraan IN 
                          (SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor')
                          AND status = 'masuk' LIMIT 1");
        
        if (!empty($existing)) {
            $error = 'Kendaraan dengan plat ini sedang parkir!';
        } else {
            // Cek atau buat kendaraan
            $vehicle_check = query("SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor'");
            
            if (empty($vehicle_check)) {
                $query_insert = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik) 
                                VALUES ('$plat_nomor', '$jenis_kendaraan_input', '$warna', '$pemilik')";
                if (!execute($query_insert)) {
                    $error = 'Gagal menambah data kendaraan!';
                    goto skip_transaction;
                }
                $id_kendaraan = get_insert_id();
            } else {
                $id_kendaraan = $vehicle_check[0]['id_kendaraan'];
            }
            
            // Get tarif
            $tarif = query("SELECT id_tarif FROM tb_tarif WHERE jenis_kendaraan = '$jenis_kendaraan_input'");
            if (empty($tarif)) {
                $error = 'Tarif untuk jenis kendaraan ini tidak ditemukan!';
                goto skip_transaction;
            }
            
            $id_tarif = $tarif[0]['id_tarif'];
            $waktu_masuk = date('Y-m-d H:i:s');
            $id_user = $_SESSION['id_user'];
            
            // Insert transaksi
            $query_insert = "INSERT INTO tb_transaksi 
                            (id_kendaraan, waktu_masuk, id_tarif, status, id_user, id_area)
                            VALUES ($id_kendaraan, '$waktu_masuk', $id_tarif, 'masuk', $id_user, $id_area)";
            
            if (execute($query_insert)) {
                // Update kapasitas area
                execute("UPDATE tb_area_parkir SET terisi = terisi + 1 WHERE id_area = $id_area");
                
                log_aktivitas($_SESSION['id_user'], "Input kendaraan masuk dengan plat $plat_nomor");
                redirect('/parkir_app/index.php', 'Kendaraan berhasil dicatat masuk!', 'success');
            } else {
                $error = 'Gagal mencatat kendaraan masuk!';
            }
        }
    }
    skip_transaction:
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-right-circle"></i> Input Kendaraan Masuk
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Plat Nomor *</label>
                        <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 1234 ABC" required autofocus>
                        <small class="text-muted">Format: [Kode Wilayah] [Nomor] [Huruf]</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kendaraan *</label>
                        <select name="jenis_kendaraan" class="form-select" required>
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            <?php foreach ($jenis_kendaraan as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Warna Kendaraan</label>
                        <input type="text" name="warna" class="form-control" placeholder="Contoh: Merah">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pemilik</label>
                        <input type="text" name="pemilik" class="form-control" placeholder="Nama pemilik kendaraan">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Area Parkir *</label>
                        <div class="row g-2" id="area-options">
                            <?php if (empty($areas)): ?>
                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle"></i> Semua area parkir sudah penuh!
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($areas as $area): ?>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="id_area" 
                                                   id="area_<?= $area['id_area'] ?>" value="<?= $area['id_area'] ?>" required>
                                            <label class="form-check-label" for="area_<?= $area['id_area'] ?>">
                                                <strong><?= htmlspecialchars($area['nama_area']) ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    Terisi: <?= $area['terisi'] ?> / <?= $area['kapasitas'] ?> 
                                                    (Tersisa: <?= $area['kapasitas'] - $area['terisi'] ?>)
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" <?= empty($areas) ? 'disabled' : '' ?>>
                                <i class="bi bi-check-circle"></i> Catat Masuk
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Box -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle"></i> Informasi Area
                </h5>
            </div>
            <div class="card-body">
                <?php 
                $all_areas = query("SELECT * FROM tb_area_parkir ORDER BY nama_area");
                foreach ($all_areas as $area):
                    $percentage = ($area['terisi'] / $area['kapasitas']) * 100;
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small><strong><?= htmlspecialchars($area['nama_area']) ?></strong></small>
                            <small><?= $area['terisi'] ?>/<?= $area['kapasitas'] ?></small>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar <?= $percentage >= 80 ? 'bg-danger' : ($percentage >= 50 ? 'bg-warning' : 'bg-success') ?>" 
                                 style="width: <?= $percentage ?>%">
                                <?= number_format($percentage, 0) ?>%
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-tag"></i> Tarif Kendaraan
                </h5>
            </div>
            <div class="card-body">
                <?php 
                $tarifs = query("SELECT * FROM tb_tarif ORDER BY jenis_kendaraan");
                foreach ($tarifs as $tarif):
                ?>
                    <div class="d-flex justify-content-between mb-2">
                        <small><?= ucfirst($tarif['jenis_kendaraan']) ?>:</small>
                        <small><strong>Rp<?= number_format($tarif['tarif_per_jam'], 0, ',', '.') ?>/jam</strong></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>
