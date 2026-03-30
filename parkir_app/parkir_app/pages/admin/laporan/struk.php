<?php
require_once '../../../helpers/session.php';

// Bisa diakses admin & petugas
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'petugas') {
    die('Akses ditolak!');
}

$id_parkir = (int)($_GET['id_parkir'] ?? 0);

if ($id_parkir <= 0) {
    die('Data tidak valid!');
}

$query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan,
          tar.tarif_per_jam, a.nama_area, u.nama_lengkap
          FROM tb_transaksi t
          JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
          JOIN tb_tarif tar ON t.id_tarif = tar.id_tarif
          JOIN tb_area_parkir a ON t.id_area = a.id_area
          JOIN tb_user u ON t.id_user = u.id_user
          WHERE t.id_parkir = $id_parkir";

$data = query($query);

if (empty($data)) {
    die('Transaksi tidak ditemukan!');
}

$data = $data[0];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <link href="../../../assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: monospace;
            background: #f8f9fa;
        }
        .struk {
            width: 320px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border: 1px dashed #000;
        }
        hr {
            border-top: 1px dashed #000;
        }
    </style>
</head>
<body onload="window.print()">

<div class="struk">
    <center>
        <h5>APLIKASI PARKIR</h5>
        <small>Struk Pembayaran</small>
        <hr>
    </center>

    <p>No Transaksi: <?= $data['id_parkir'] ?></p>
    <p>Plat: <?= htmlspecialchars($data['plat_nomor']) ?></p>
    <p>Jenis: <?= ucfirst($data['jenis_kendaraan']) ?></p>
    <p>Area: <?= htmlspecialchars($data['nama_area']) ?></p>

    <hr>

    <p>Masuk: <?= date('d/m/Y H:i', strtotime($data['waktu_masuk'])) ?></p>
    <p>Keluar: <?= date('d/m/Y H:i', strtotime($data['waktu_keluar'])) ?></p>
    <p>Durasi: <?= $data['durasi_jam'] ?> jam</p>

    <hr>

    <p>Tarif/Jam: Rp<?= number_format($data['tarif_per_jam'],0,',','.') ?></p>
    <h5>Total: Rp<?= number_format($data['biaya_total'],0,',','.') ?></h5>

    <hr>

    <p>Petugas: <?= htmlspecialchars($data['nama_lengkap']) ?></p>

    <center>
        <small>Terima Kasih Atas Kunjungan Anda</small>
    </center>
</div>

</body>
</html>