<?php
require_once '../../../helpers/session.php';
require_role ('admin');

$page = 'laporan_aktivitas';
$page_title = 'Log Aktivitas - Aplikasi Parkir';

// ===============================
// HANDLE FILTER
// ===============================
$filter_user = $_GET['filter_user'] ?? '';
$filter_date_from = $_GET['filter_date_from'] ?? '';
$filter_date_to = $_GET['filter_date_to'] ?? '';

$filter_user = escape_string($filter_user);
$filter_date_from = escape_string($filter_date_from);
$filter_date_to = escape_string($filter_date_to);

// ===============================
// DATA USER UNTUK DROPDOWN
// ===============================
$users = query("SELECT id_user, nama_lengkap 
                FROM tb_user 
                WHERE status_aktif = 1 
                ORDER BY nama_lengkap");

// ===============================
// DATA KENDARAAN KELUAR
// ===============================
$query_keluar = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan,
                  u.nama_lengkap, a.nama_area
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  JOIN tb_user u ON t.id_user = u.id_user
                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                  WHERE t.status = 'keluar'";

if (!empty($filter_user)) {
    $query_keluar .= " AND t.id_user = $filter_user";
}

if (!empty($filter_date_from)) {
    $query_keluar .= " AND DATE(t.waktu_keluar) >= '$filter_date_from'";
}

if (!empty($filter_date_to)) {
    $query_keluar .= " AND DATE(t.waktu_keluar) <= '$filter_date_to'";
}

$query_keluar .= " ORDER BY t.waktu_keluar DESC";

$data_keluar = query($query_keluar);

// ===============================
// DATA LOG AKTIVITAS UMUM
// ===============================
$query_log = "SELECT la.*, u.nama_lengkap 
              FROM tb_log_aktivitas la
              JOIN tb_user u ON la.id_user = u.id_user
              WHERE 1=1";

if (!empty($filter_user)) {
    $query_log .= " AND la.id_user = $filter_user";
}

if (!empty($filter_date_from)) {
    $query_log .= " AND DATE(la.waktu_aktivitas) >= '$filter_date_from'";
}

if (!empty($filter_date_to)) {
    $query_log .= " AND DATE(la.waktu_aktivitas) <= '$filter_date_to'";
}

$query_log .= " ORDER BY la.waktu_aktivitas DESC";

$logs = query($query_log);

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-12">

        <!-- FILTER -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-search"></i> Filter Data
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">User</label>
                        <select name="filter_user" class="form-select">
                            <option value="">Semua User</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id_user'] ?>"
                                    <?= $filter_user == $user['id_user'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user['nama_lengkap']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="filter_date_from"
                            class="form-control"
                            value="<?= $filter_date_from ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Hingga Tanggal</label>
                        <input type="date" name="filter_date_to"
                            class="form-control"
                            value="<?= $filter_date_to ?>">
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <!-- ============================= -->
        <!-- TABEL KENDARAAN KELUAR -->
        <!-- ============================= -->
        <div class="card mb-4 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-box-arrow-right"></i> Data Kendaraan Keluar
                </h5>
            </div>
            <div class="card-body">

                <?php if (empty($data_keluar)): ?>
                    <p class="text-muted text-center">Belum ada kendaraan keluar.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Plat</th>
                                    <th>Jenis</th>
                                    <th>Area</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Durasi</th>
                                    <th>Total</th>
                                    <th>Petugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($data_keluar as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= htmlspecialchars($row['plat_nomor']) ?></strong></td>
                                        <td><?= ucfirst($row['jenis_kendaraan']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_area']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_masuk'])) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_keluar'])) ?></td>
                                        <td><?= $row['durasi_jam'] ?> jam</td>
                                        <td>
                                            <span class="badge bg-primary">
                                                Rp<?= number_format($row['biaya_total'], 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                        <td>
                                            <a href="struk.php?id_parkir=<?= $row['id_parkir'] ?>"
                                                class="btn btn-sm btn-outline-success"
                                                target="_blank">
                                                <i class="bi bi-receipt"></i> Lihat Struk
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


        <!-- ============================= -->
        <!-- TABEL LOG AKTIVITAS -->
        <!-- ============================= -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i> Log Aktivitas Sistem
                </h5>
            </div>
            <div class="card-body">

                <?php if (empty($logs)): ?>
                    <p class="text-muted text-center">Belum ada data aktivitas.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Waktu</th>
                                    <th>User</th>
                                    <th>Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i:s', strtotime($log['waktu_aktivitas'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($log['nama_lengkap']) ?></strong>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($log['aktivitas']) ?>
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