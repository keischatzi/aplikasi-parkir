<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Aplikasi Parkir' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
   <style>

body{
background:#fff5f8;
font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */

.sidebar{
background: linear-gradient(180deg,#ff4fa3,#ff80bf);
position: fixed;
left: 0;
top: 0;
width: 250px;
height: 100vh;
overflow-y: auto;
padding-top: 20px;
color: white;
box-shadow: 4px 0 20px rgba(0,0,0,0.05);
}

.sidebar-brand{
padding: 20px;
text-align: center;
margin-bottom: 25px;
border-bottom: 1px solid rgba(255,255,255,0.2);
}

.sidebar-brand h5{
margin: 0;
font-weight: 700;
letter-spacing: 0.5px;
}

/* MENU */

.nav-link{
color: rgba(255,255,255,0.9) !important;
padding: 12px 25px;
margin: 6px 10px;
border-radius: 8px;
transition: all 0.25s ease;
font-weight: 500;
}

.nav-link:hover{
color: white !important;
background-color: rgba(255,255,255,0.15);
transform: translateX(3px);
}

.nav-link.active{
color: white !important;
background-color: rgba(255,255,255,0.25);
font-weight: 600;
}

/* MAIN CONTENT */

.main-content{
margin-left: 250px;
padding: 25px;
}

/* NAVBAR */

.navbar-top{
background: white;
box-shadow: 0 5px 20px rgba(0,0,0,0.05);
margin-bottom: 30px;
border-radius: 10px;
padding: 10px 20px;
}

.navbar-top .navbar-brand{
color:#ff4fa3;
font-weight:600;
}

/* CARD */

.card{
box-shadow:0 10px 30px rgba(0,0,0,0.05);
border:none;
border-radius:12px;
margin-bottom:20px;
transition:0.25s;
}

.card:hover{
transform:translateY(-4px);
box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.card-header{
background: linear-gradient(135deg,#ff4fa3,#ff80bf);
color:white;
border:none;
border-radius:12px 12px 0 0;
font-weight:600;
}

/* BUTTON */

.btn-primary{
background: linear-gradient(135deg,#ff4fa3,#ff80bf);
border:none;
border-radius:8px;
}

.btn-primary:hover{
background: linear-gradient(135deg,#e63c91,#ff6fb5);
}

/* TABLE */

.table-hover tbody tr:hover{
background-color:#fff1f6;
}

/* PAGE TITLE */

.page-title{
color:#ff4fa3;
font-weight:700;
margin-bottom:20px;
padding-bottom:12px;
border-bottom:3px solid #ff4fa3;
display:inline-block;
}

/* MOBILE */

@media (max-width: 768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main-content{
margin-left:0;
}

}

</style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-p-square"></i> Parkir App</h5>
            <small><?= ucfirst($_SESSION['role']) ?></small>
        </div>

        <nav class="nav flex-column">
            <a href="index.php" class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i> Dashboard
            </a>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <hr class="bg-white-50">
                <small class="text-white-50 ps-3">ADMIN PANEL</small>
                <a href="/parkir_app/pages/admin/user/index.php"
   class="nav-link <?= $page === 'user' ? 'active' : '' ?>">
    <i class="bi bi-people"></i> Manajemen User</a>
                <a href="/parkir_app/pages/admin/tarif/index.php" class="nav-link <?= $page === 'tarif' ? 'active' : '' ?>">
                    <i class="bi bi-tag"></i> Manajemen Tarif
                </a>
                <a href="/parkir_app/pages/admin/area/index.php" class="nav-link <?= $page === 'area' ? 'active' : '' ?>">
                    <i class="bi bi-map"></i> Manajemen Area Parkir
                </a>
                <a href="/parkir_app/pages/admin/laporan/index.php" class="nav-link <?= $page === 'laporan_aktivitas' ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i> Log Aktivitas
                </a>
            <?php endif; ?>

            <?php if ($_SESSION['role'] === 'petugas'): ?>
                <hr class="bg-white-50">
                <small class="text-white-50 ps-3">PETUGAS PANEL</small>
                <a href="/parkir_app/pages/petugas/transaksi/index.php" class="nav-link <?= $page === 'operasional' ? 'active' : '' ?>">
                    <i class="bi bi-currency-dollar"></i> Operasional Parkir
                </a>
                <a href="/parkir_app/pages/petugas/cek_stok.php" class="nav-link <?= $page === 'cek_stok' ? 'active' : '' ?>">
                    <i class="bi bi-eye"></i> Cek Stok
                </a>
            <?php endif; ?>

            <?php if ($_SESSION['role'] === 'owner'): ?>
                <hr class="bg-white-50">
                <small class="text-white-50 ps-3">OWNER PANEL</small>
                <a href="/parkir_app/pages/owner/laporan/index.php" class="nav-link <?= $page === 'laporan_owner' ? 'active' : '' ?>">
                    <i class="bi bi-graph-up"></i> Laporan & Monitoring
                </a>
            <?php endif; ?>

            <hr class="bg-white-50">
            <a href="/parkir_app/logout.php" class="nav-link">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-top">
            <div class="container-fluid">
                <span class="navbar-text">
                    Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>
                </span>
            </div>
        </nav>

        <div class="container-fluid">
            <?php
            $msg = get_message();
            if ($msg):
            ?>
                <div class="alert alert-<?= $msg['type'] === 'success' ? 'success' : ($msg['type'] === 'error' ? 'danger' : 'info') ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($msg['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
