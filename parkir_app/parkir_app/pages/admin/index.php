<?php
require_once '../../helpers/session.php';
require_role('admin');

$page = 'dashboard';
$page_title = 'Dashboard Admin - Aplikasi Parkir';

include '../../templates/header.php';

$total_user = query("SELECT COUNT(*) as total FROM tb_user")[0]['total'];
$total_area = query("SELECT COUNT(*) as total FROM tb_area_parkir")[0]['total'];
$total_kendaraan = query("SELECT COUNT(*) as total FROM tb_kendaraan")[0]['total'];
$total_transaksi = query("SELECT COUNT(*) as total FROM tb_transaksi")[0]['total'];
$total_pendapatan = query("SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
?>

<h1 class="page-title">Dashboard Admin</h1>

<div class="row">

<div class="col-md-3">
    <div class="card p-3">
        <p>Total User</p>
        <h3><?= $total_user ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Total Area</p>
        <h3><?= $total_area ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Total Kendaraan</p>
        <h3><?= $total_kendaraan ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Total Transaksi</p>
        <h3><?= $total_transaksi ?></h3>
    </div>
</div>

<div class="col-md-3 mt-3">
    <div class="card p-3">
        <p>Total Pendapatan</p>
        <h3>Rp<?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></h3>
    </div>
</div>

</div>

<?php include '../../templates/footer.php'; ?>