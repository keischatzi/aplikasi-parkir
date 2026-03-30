<?php
require_once '../../helpers/session.php';
require_role('petugas');

$page = 'dashboard';
$page_title = 'Dashboard Petugas - Aplikasi Parkir';

include '../../templates/header.php';

$transaksi_masuk = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='masuk'")[0]['total'];
$transaksi_keluar = query("SELECT COUNT(*) as total FROM tb_transaksi WHERE status='keluar'")[0]['total'];
$area_penuh = query("SELECT COUNT(*) as total FROM tb_area_parkir WHERE terisi >= kapasitas")[0]['total'];
?>

<h1 class="page-title">Dashboard Petugas</h1>

<div class="row">

<div class="col-md-3">
    <div class="card p-3">
        <p>Kendaraan Masuk</p>
        <h3><?= $transaksi_masuk ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Kendaraan Keluar</p>
        <h3><?= $transaksi_keluar ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3">
        <p>Area Penuh</p>
        <h3><?= $area_penuh ?></h3>
    </div>
</div>

</div>

<?php include '../../templates/footer.php'; ?>