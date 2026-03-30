<?php
require_once '../../../helpers/session.php';
require_role('petugas');

$page = 'transaksi_keluar';
$page_title = 'Proses Kendaraan Keluar - Aplikasi Parkir';

$error = '';
$success = '';
$transaksi = null;
$biaya_total = 0;
$durasi_jam = 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat_nomor = escape_string($_POST['plat_nomor'] ?? '');
    
    if (empty($plat_nomor)) {
        $error = 'Plat nomor tidak boleh kosong!';
    } else {
        // Cari transaksi masuk yang belum keluar
        $query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, tar.tarif_per_jam, a.nama_area
                 FROM tb_transaksi t
                 JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                 JOIN tb_tarif tar ON t.id_tarif = tar.id_tarif
                 JOIN tb_area_parkir a ON t.id_area = a.id_area
                 WHERE k.plat_nomor = '$plat_nomor' AND t.status = 'masuk'
                 ORDER BY t.waktu_masuk DESC LIMIT 1";
        
        $result = query($query);
        
        if (empty($result)) {
            $error = 'Kendaraan dengan plat ini tidak ditemukan atau sudah keluar!';
        } else {
            $transaksi = $result[0];
            
            // Hitung durasi dan biaya
            $waktu_masuk = new DateTime($transaksi['waktu_masuk']);
            $waktu_keluar = new DateTime();
            $interval = $waktu_masuk->diff($waktu_keluar);
            
            $jam = $interval->h + ($interval->days * 24);
            $menit = $interval->i;
            
            // Hitung durasi: dibulatkan ke atas per jam
            $durasi_jam = $jam + ($menit > 0 ? 1 : 0);
            if ($durasi_jam == 0) $durasi_jam = 1;
            
            $biaya_total = $durasi_jam * $transaksi['tarif_per_jam'];
        }
    }
}

// Handle pembayaran
if (isset($_GET['process']) && $_GET['process'] == 'pay') {
    $id_parkir = (int)($_GET['id_parkir'] ?? 0);
    $durasi = (int)($_GET['durasi'] ?? 0);
    $biaya = (int)($_GET['biaya'] ?? 0);
    
    if ($id_parkir > 0 && $durasi > 0 && $biaya >= 0) {
        $waktu_keluar = date('Y-m-d H:i:s');
        $id_user = $_SESSION['id_user'];
        
        // Update transaksi
        $query_update = "UPDATE tb_transaksi 
                        SET waktu_keluar = '$waktu_keluar', 
                            durasi_jam = $durasi, 
                            biaya_total = $biaya, 
                            status = 'keluar',
                            id_user = $id_user
                        WHERE id_parkir = $id_parkir";
        
        if (execute($query_update)) {
            // Update kapasitas area
            $transaksi_data = query("SELECT id_area FROM tb_transaksi WHERE id_parkir = $id_parkir")[0];
            execute("UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = " . $transaksi_data['id_area']);
            
            log_aktivitas($_SESSION['id_user'], "Proses kendaraan keluar - ID Parkir: $id_parkir");
           header("Location: struk.php?id_parkir=$id_parkir");
exit;
        } else {
            $error = 'Gagal memproses pembayaran!';
        }
    }
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-left-circle"></i> Proses Kendaraan Keluar
                </h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Form Pencarian -->
                <form method="POST" class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Cari Plat Nomor *</label>
                        <input type="text" name="plat_nomor" class="form-control" 
                               placeholder="Contoh: B 1234 ABC" autofocus required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>

                <!-- Detail Transaksi -->
                <?php if ($transaksi): ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">Data Kendaraan</h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-muted"><small>Plat Nomor</small></td>
                                            <td><strong><?= htmlspecialchars($transaksi['plat_nomor']) ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted"><small>Jenis</small></td>
                                            <td><?= ucfirst($transaksi['jenis_kendaraan']) ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted"><small>Area Parkir</small></td>
                                            <td><?= htmlspecialchars($transaksi['nama_area']) ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">Waktu Parkir</h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-muted"><small>Jam Masuk</small></td>
                                            <td><strong><?= date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])) ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted"><small>Jam Keluar</small></td>
                                            <td><strong><?= date('d/m/Y H:i', strtotime(date('Y-m-d H:i:s'))) ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted"><small>Durasi</small></td>
                                            <td><span class="badge bg-info"><?= $durasi_jam ?> jam</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3 border-primary">
                        <div class="card-body">
                            <div class="row align-items-end">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Tarif Per Jam</label>
                                        <h5>Rp<?= number_format($transaksi['tarif_per_jam'], 0, ',', '.') ?></h5>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Durasi</label>
                                        <h5><?= $durasi_jam ?> jam</h5>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>Total Biaya</h4>
                                <h3 class="text-primary">
                                    Rp<?= number_format($biaya_total, 0, ',', '.') ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <!-- Form Pembayaran -->
                    <div class="mt-4">
                        <a href="keluar.php?process=pay&id_parkir=<?= $transaksi['id_parkir'] ?>&durasi=<?= $durasi_jam ?>&biaya=<?= $biaya_total ?>" 
                           class="btn btn-success btn-lg w-100"
                           onclick="return confirm('Proses pembayaran dan keluarkan kendaraan?')">
                            <i class="bi bi-check-circle"></i> Proses Pembayaran & Keluarkan
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle"></i> Panduan
                </h5>
            </div>
            <div class="card-body">
                <ol class="mb-0">
                    <li>Masukkan plat nomor kendaraan</li>
                    <li>Sistem akan mencari transaksi masuk</li>
                    <li>Verifikasi data dan biaya parkir</li>
                    <li>Proses pembayaran dan keluarkan kendaraan</li>
                </ol>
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
