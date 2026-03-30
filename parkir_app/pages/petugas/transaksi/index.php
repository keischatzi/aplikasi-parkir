<?php
require_once '../../../helpers/session.php';
require_role('petugas');

$page = 'operasional';
$page_title = 'Operasional Parkir - Aplikasi Parkir';

// Get data transaksi hari ini
$today = date('Y-m-d');
$transaksi_masuk = query("SELECT COUNT(*) as total FROM tb_transaksi 
                          WHERE DATE(waktu_masuk) = '$today' AND status = 'masuk'")[0]['total'];
$transaksi_keluar = query("SELECT COUNT(*) as total FROM tb_transaksi 
                           WHERE DATE(waktu_keluar) = '$today' AND status = 'keluar'")[0]['total'];

// Get daftar kendaraan yang sedang parkir
$kendaraan_parkir = query("SELECT t.id_parkir, k.plat_nomor, k.jenis_kendaraan, t.waktu_masuk, 
                                   a.nama_area, TIMESTAMPDIFF(HOUR, t.waktu_masuk, NOW()) as durasi_jam
                          FROM tb_transaksi t
                          JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                          JOIN tb_area_parkir a ON t.id_area = a.id_area
                          WHERE t.status = 'masuk'
                          ORDER BY t.waktu_masuk ASC");

include '../../../templates/header.php';
?>

<h1 class="page-title"><i class="bi bi-car-front"></i> Operasional Parkir</h1>

<!-- Info Stats -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Masuk Hari Ini</p>
                        <h3 class="mb-0" style="color: #667eea;"><?= $transaksi_masuk ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-arrow-down-circle" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Keluar Hari Ini</p>
                        <h3 class="mb-0" style="color: #764ba2;"><?= $transaksi_keluar ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-arrow-up-circle" style="font-size: 40px; color: #764ba2; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Sedang Parkir</p>
                        <h3 class="mb-0" style="color: #90a728;"><?= count($kendaraan_parkir) ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-car-front" style="font-size: 40px; color: #a72828; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Aksi Cepat</p>
                        <small class="text-muted">Menu operasional</small>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-lightning-fill" style="font-size: 40px; color: #ffc107; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tombol Aksi -->
<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group w-100" role="group">
            <a href="masuk.php" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle"></i> Input Kendaraan Masuk
            </a>
            <a href="keluar.php" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle"></i> Proses Kendaraan Keluar
            </a>
            <a href="cek_stok.php" class="btn btn-primary btn-lg">
                <i class="bi bi-eye"></i> Cek Stok Parkir
            </a>
        </div>
    </div>
</div>

<!-- Daftar Kendaraan Sedang Parkir -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list"></i> Kendaraan Sedang Parkir
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($kendaraan_parkir)): ?>
                    <p class="text-muted text-center">Tidak ada kendaraan yang sedang parkir.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Plat Nomor</th>
                                    <th>Jenis</th>
                                    <th>Jam Masuk</th>
                                    <th>Durasi</th>
                                    <th>Area</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($kendaraan_parkir as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= htmlspecialchars($item['plat_nomor']) ?></strong></td>
                                        <td><?= ucfirst($item['jenis_kendaraan']) ?></td>
                                        <td><small><?= date('H:i', strtotime($item['waktu_masuk'])) ?></small></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= $item['durasi_jam'] ?> jam
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($item['nama_area']) ?></td>
                                        <td>
                                            <a href="keluar.php?plat_nomor=<?= urlencode($item['plat_nomor']) ?>"
                                                class="btn btn-sm btn-success">
                                                <i class="bi bi-arrow-right"></i> Keluar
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