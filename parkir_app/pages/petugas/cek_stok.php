<?php
require_once '../../helpers/session.php';
require_role('petugas');

$page = 'cek_stok';
$page_title = 'Cek Stok Parkir - Aplikasi Parkir';

// Get data area parkir
$areas = query("SELECT a.*, 
                       COUNT(CASE WHEN t.status = 'masuk' THEN 1 END) as kendaraan_parkir
                FROM tb_area_parkir a
                LEFT JOIN tb_transaksi t ON a.id_area = t.id_area AND t.status = 'masuk'
                GROUP BY a.id_area
                ORDER BY a.nama_area");

// Get total
$total_kapasitas = query("SELECT SUM(kapasitas) as total FROM tb_area_parkir")[0]['total'] ?? 0;
$total_terisi = query("SELECT SUM(terisi) as total FROM tb_area_parkir")[0]['total'] ?? 0;
$total_kosong = $total_kapasitas - $total_terisi;

include '../../templates/header.php';
?>

<h1 class="page-title"><i class="bi bi-eye"></i> Cek Stok Parkir</h1>

<!-- Info Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Total Kapasitas</p>
                        <h3 class="mb-0" style="color: #667eea;"><?= $total_kapasitas ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-grid-3x3-gap" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Terisi</p>
                        <h3 class="mb-0" style="color: #dc3545;"><?= $total_terisi ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-car-front" style="font-size: 40px; color: #dc3545; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Kosong</p>
                        <h3 class="mb-0" style="color: #28a745;"><?= $total_kosong ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-suit-heart" style="font-size: 40px; color: #28a745; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Total -->
<?php 
$percentage_total = $total_kapasitas > 0 ? ($total_terisi / $total_kapasitas) * 100 : 0;
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <h6>Penggunaan Kapasitas Total</h6>
                    <h6><?= number_format($percentage_total, 1) ?>%</h6>
                </div>
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar <?= $percentage_total >= 90 ? 'bg-danger' : ($percentage_total >= 70 ? 'bg-warning' : 'bg-success') ?>" 
                         style="width: <?= $percentage_total ?>%">
                        <?= $total_terisi ?> / <?= $total_kapasitas ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail Area -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-map"></i> Detail Stok Per Area
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Area</th>
                                <th>Kapasitas</th>
                                <th>Terisi</th>
                                <th>Kosong</th>
                                <th>Persentase</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($areas as $area): 
                                $percentage = ($area['terisi'] / $area['kapasitas']) * 100;
                                $status = $percentage >= 90 ? 'Penuh' : ($percentage >= 70 ? 'Hampir Penuh' : 'Tersedia');
                                $status_class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($area['nama_area']) ?></strong></td>
                                    <td><?= $area['kapasitas'] ?></td>
                                    <td>
                                        <span class="badge bg-danger"><?= $area['terisi'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success"><?= $area['kapasitas'] - $area['terisi'] ?></span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-<?= $status_class ?>" 
                                                 style="width: <?= $percentage ?>%">
                                                <?= number_format($percentage, 1) ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $status_class ?>">
                                            <?= $status ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Button -->
<div class="row mt-4">
    <div class="col-12">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak Laporan Stok
        </button>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
