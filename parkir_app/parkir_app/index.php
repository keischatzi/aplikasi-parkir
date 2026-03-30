<?php
require_once 'helpers/session.php';
require_login();

$page = 'dashboard';
$page_title = 'Dashboard - Aplikasi Parkir';

include 'templates/header.php';
?>

<h1 class="page-title"><i class="bi bi-house-door"></i> Dashboard</h1>

<div class="row">
    <?php
    if ($_SESSION['role'] === 'admin') {
        // Dashboard Admin
        $total_user = query("SELECT COUNT(*) as total FROM tb_user")[0]['total'];
        $total_area = query("SELECT COUNT(*) as total FROM tb_area_parkir")[0]['total'];
        $total_kendaraan = query("SELECT COUNT(*) as total FROM tb_kendaraan")[0]['total'];
        $total_transaksi = query("SELECT COUNT(*) as total FROM tb_transaksi")[0]['total'];
        $total_pendapatan = query("SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
    ?>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="text-muted mb-0">Total User</p>
                            <h3 class="mb-0" style="color: #667eea;"><?= $total_user ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-people" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Total Area</p>
                            <h3 class="mb-0" style="color: #764ba2;"><?= $total_area ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-map" style="font-size: 40px; color: #764ba2; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Total Kendaraan</p>
                            <h3 class="mb-0" style="color: #667eea;"><?= $total_kendaraan ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-car-front" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Total Transaksi</p>
                            <h3 class="mb-0" style="color: #764ba2;"><?= $total_transaksi ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-currency-dollar" style="font-size: 40px; color: #764ba2; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Total Pendapatan</p>
                            <h3 class="mb-0" style="color: #667eea;">Rp<?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-cash-coin" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } elseif ($_SESSION['role'] === 'petugas') {
        // Dashboard Petugas
        $transaksi_masuk = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='masuk'")[0]['total'];
        $transaksi_keluar = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
        $area_penuh = query("SELECT COUNT(*) as total FROM tb_area_parkir WHERE terisi >= kapasitas")[0]['total'];
    ?>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="text-muted mb-0">Kendaraan Masuk (Hari Ini)</p>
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
                            <p class="text-muted mb-0">Kendaraan Keluar (Hari Ini)</p>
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
                            <p class="text-muted mb-0">Area Penuh</p>
                            <h3 class="mb-0" style="color: #dc3545;"><?= $area_penuh ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-exclamation-circle" style="font-size: 40px; color: #dc3545; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } elseif ($_SESSION['role'] === 'owner') {
        // Dashboard Owner
        $total_pendapatan = query("SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
        $total_transaksi = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
        $rata_pendapatan = $total_transaksi > 0 ? $total_pendapatan / $total_transaksi : 0;
    ?>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="text-muted mb-0">Total Pendapatan</p>
                            <h3 class="mb-0" style="color: #667eea;">Rp<?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-cash-coin" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Total Transaksi</p>
                            <h3 class="mb-0" style="color: #764ba2;"><?= $total_transaksi ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-currency-dollar" style="font-size: 40px; color: #764ba2; opacity: 0.3;"></i>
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
                            <p class="text-muted mb-0">Rata-rata Transaksi</p>
                            <h3 class="mb-0" style="color: #667eea;">Rp<?= number_format($rata_pendapatan, 0, ',', '.') ?></h3>
                        </div>
                        <div class="ms-auto">
                            <i class="bi bi-graph-up" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include 'templates/footer.php'; ?>
