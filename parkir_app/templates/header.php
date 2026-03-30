<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Aplikasi Parkir' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            z-index: 9999 !important;
        }

        .main-content {
            position: relative;
        }

        :root {
            --blue-primary: #3b82f6;
            --blue-dark: #2563eb;
            --blue-light: #e0edff;

            --orange-primary: #f97316;
            --orange-light: #fff4e6;

            --main-gradient: linear-gradient(135deg, #3b82f6 0%, #f97316 100%);
        }

        body {
            background-color: #f4f7fb;
        }

        .sidebar {
            background: var(--main-gradient);
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            padding-top: 20px;
            color: white;
            box-shadow: 4px 0 15px rgba(59, 130, 246, 0.2);
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand small {
            display: block;
            margin-top: 5px;
            opacity: 0.9;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 3px 10px;
            border-radius: 20px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 12px 25px;
            margin: 3px 10px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .nav-link:hover {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: var(--orange-primary) !important;
            background-color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-link.active i {
            color: var(--orange-primary);
        }

        hr.bg-white-50 {
            background: rgba(255, 255, 255, 0.2);
            height: 2px;
            margin: 15px 0;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .navbar-top {
            background: white;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
            margin-bottom: 30px;
            border-radius: 15px;
            padding: 10px 20px;
        }

        .navbar-top .navbar-text {
            color: #666;
            font-size: 1.1rem;
        }

        .navbar-top .navbar-text strong {
            color: var(--blue-primary);
            font-weight: 600;
        }

        .card {
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.08);
            border: none;
            border-radius: 20px;
            margin-bottom: 25px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(59, 130, 246, 0.15);
        }

        .card-header {
            background: var(--main-gradient);
            color: white;
            border: none;
            border-radius: 20px 20px 0 0;
            padding: 15px 25px;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .card-header i {
            margin-right: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #f97316 100%);
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #f97316 100%);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-outline-primary {
            color: var(--blue-primary);
            border-color: var(--blue-primary);
            border-radius: 50px;
        }

        .btn-outline-primary:hover {
            background: var(--blue-primary);
            border-color: var(--blue-primary);
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: var(--blue-light);
        }

        .table thead th {
            border-bottom: 2px solid var(--blue-primary);
            color: #555;
            font-weight: 600;
        }

        .page-title {
            color: #444;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--blue-primary);
            display: inline-block;
        }

        .alert {
            border-radius: 15px;
            border: none;
            border-left: 5px solid;
        }

        .alert-success {
            border-left-color: #28a745;
            background-color: #e8f5e9;
        }

        .alert-danger {
            border-left-color: #dc3545;
            background-color: #ffebee;
        }

        .alert-info {
            border-left-color: var(--blue-primary);
            background-color: var(--blue-light);
        }

        .badge-pink {
            background: var(--main-gradient);
            color: white;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .nav-link:hover {
                transform: none;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e0edff;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--blue-primary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--blue-dark);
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