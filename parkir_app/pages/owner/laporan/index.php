<?php
require_once '../../../helpers/session.php';
require_role('owner');

$page = 'laporan_owner';
$page_title = 'Laporan & Monitoring - Aplikasi Parkir';

// Handle filter
$filter_type = $_GET['filter_type'] ?? 'harian';
$filter_date = $_GET['filter_date'] ?? date('Y-m-d');
$filter_month = $_GET['filter_month'] ?? date('Y-m');

$query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, tar.tarif_per_jam, u.nama_lengkap
         FROM tb_transaksi t
         JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
         JOIN tb_tarif tar ON t.id_tarif = tar.id_tarif
         JOIN tb_user u ON t.id_user = u.id_user
         WHERE t.status = 'keluar'";

$title_laporan = '';
$subtitle = '';

if ($filter_type === 'harian') {
    $filter_date = escape_string($filter_date);
    $query .= " AND DATE(t.waktu_keluar) = '$filter_date'";
    $title_laporan = 'Laporan Harian';
    $subtitle = date('d/m/Y', strtotime($filter_date));
} elseif ($filter_type === 'bulanan') {
    $filter_month = escape_string($filter_month);
    $query .= " AND DATE_FORMAT(t.waktu_keluar, '%Y-%m') = '$filter_month'";
    $title_laporan = 'Laporan Bulanan';
    $subtitle = date('F Y', strtotime($filter_month . '-01'));
} else {
    $query .= " AND DATE(t.waktu_keluar) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    $title_laporan = 'Laporan 30 Hari Terakhir';
}

$query .= " ORDER BY t.waktu_keluar DESC";

$transaksi = query($query);

// Hitung statistik
$total_transaksi = count($transaksi);
$total_pendapatan = 0;
$pendapatan_motor = 0;
$pendapatan_mobil = 0;
$pendapatan_lainnya = 0;

foreach ($transaksi as $t) {
    $total_pendapatan += $t['biaya_total'];
    if ($t['jenis_kendaraan'] === 'motor') {
        $pendapatan_motor += $t['biaya_total'];
    } elseif ($t['jenis_kendaraan'] === 'mobil') {
        $pendapatan_mobil += $t['biaya_total'];
    } else {
        $pendapatan_lainnya += $t['biaya_total'];
    }
}

$rata_transaksi = $total_transaksi > 0 ? $total_pendapatan / $total_transaksi : 0;

include '../../../templates/header.php';
?>

<h1 class="page-title"><i class="bi bi-graph-up"></i> Laporan & Monitoring</h1>

<!-- Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Tipe Laporan</label>
                        <select name="filter_type" class="form-select" onchange="this.form.submit()">
                            <option value="harian" <?= $filter_type === 'harian' ? 'selected' : '' ?>>Harian</option>
                            <option value="bulanan" <?= $filter_type === 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                            <option value="30hari" <?= $filter_type === '30hari' ? 'selected' : '' ?>>30 Hari</option>
                        </select>
                    </div>

                    <?php if ($filter_type === 'harian'): ?>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="filter_date" class="form-control" value="<?= $filter_date ?>" onchange="this.form.submit()">
                        </div>
                    <?php elseif ($filter_type === 'bulanan'): ?>
                        <div class="col-md-3">
                            <label class="form-label">Bulan</label>
                            <input type="month" name="filter_month" class="form-control" value="<?= $filter_month ?>" onchange="this.form.submit()">
                        </div>
                    <?php endif; ?>

                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Cetak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="text-muted mb-0">Total Transaksi</p>
                        <h3 class="mb-0" style="color: #667eea;"><?= $total_transaksi ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-receipt" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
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
                        <h3 class="mb-0" style="color: #764ba2;">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-cash-coin" style="font-size: 40px; color: #764ba2; opacity: 0.3;"></i>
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
                        <h3 class="mb-0" style="color: #667eea;">Rp<?= number_format($rata_transaksi, 0, ',', '.') ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-graph-up" style="font-size: 40px; color: #667eea; opacity: 0.3;"></i>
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
                        <p class="text-muted mb-0">Pendapatan Motor</p>
                        <h3 class="mb-0" style="color: #28a745;">Rp<?= number_format($pendapatan_motor, 0, ',', '.') ?></h3>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-brightness-high" style="font-size: 40px; color: #28a745; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Pendapatan -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pendapatan Berdasarkan Jenis Kendaraan</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Motor</td>
                        <td class="text-end"><strong>Rp<?= number_format($pendapatan_motor, 0, ',', '.') ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Mobil</td>
                        <td class="text-end"><strong>Rp<?= number_format($pendapatan_mobil, 0, ',', '.') ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lainnya</td>
                        <td class="text-end"><strong>Rp<?= number_format($pendapatan_lainnya, 0, ',', '.') ?></strong></td>
                    </tr>
                    <tr class="border-top">
                        <td class="text-muted"><strong>Total</strong></td>
                        <td class="text-end"><strong>Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ringkasan <?= $title_laporan ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Periode</td>
                        <td class="text-end"><strong><?= $subtitle ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Transaksi</td>
                        <td class="text-end"><strong><?= $total_transaksi ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Rata-rata/Transaksi</td>
                        <td class="text-end"><strong>Rp<?= number_format($rata_transaksi, 0, ',', '.') ?></strong></td>
                    </tr>
                    <tr class="border-top">
                        <td class="text-muted"><strong>Total Pendapatan</strong></td>
                        <td class="text-end"><strong>Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Detail Transaksi -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Transaksi <?= $title_laporan ?></h5>
            </div>
            <div class="card-body">
                <?php if (empty($transaksi)): ?>
                    <p class="text-muted text-center">Belum ada transaksi untuk periode ini.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal/Jam</th>
                                    <th>Plat Nomor</th>
                                    <th>Jenis</th>
                                    <th>Durasi</th>
                                    <th>Tarif</th>
                                    <th>Biaya</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($transaksi as $t): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <small><?= date('d/m/Y H:i', strtotime($t['waktu_keluar'])) ?></small>
                                        </td>
                                        <td><strong><?= htmlspecialchars($t['plat_nomor']) ?></strong></td>
                                        <td><?= ucfirst($t['jenis_kendaraan']) ?></td>
                                        <td><?= $t['durasi_jam'] ?> jam</td>
                                        <td>Rp<?= number_format($t['tarif_per_jam'], 0, ',', '.') ?></td>
                                        <td><strong>Rp<?= number_format($t['biaya_total'], 0, ',', '.') ?></strong></td>
                                        <td><small><?= htmlspecialchars($t['nama_lengkap']) ?></small></td>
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
