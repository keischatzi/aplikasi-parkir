<?php
require_once '../../helpers/session.php';
require_role('owner');

$page = 'dashboard';
$page_title = 'Dashboard Owner - Aplikasi Parkir';

include '../../templates/header.php';

$total_pendapatan = query("SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
$total_transaksi = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
$rata_pendapatan = $total_transaksi > 0 ? $total_pendapatan / $total_transaksi : 0;
?>

<h1 class="page-title">Dashboard Owner</h1>

<div class="row">

<div class="col-md-3">
    <div class="card p-3">
        <p>Total Pendapatan</p>
        <h3>Rp<?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Total Transaksi</p>
        <h3><?= $total_transaksi ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Rata-rata Transaksi</p>
        <h3>Rp<?= number_format($rata_pendapatan, 0, ',', '.') ?></h3>
    </div>
</div>

</div>

<?php include '../../templates/footer.php'; ?>