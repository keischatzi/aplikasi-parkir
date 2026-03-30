<?php

//Session Helper
//File untuk mengelola session dan fungsi umum

session_start();

require_once __DIR__ . '/../config/config.php';

// Fungsi untuk login (TANPA HASH)
function login($username, $password)
{
    global $conn;

    $username = escape_string($username);
    $password = escape_string($password);

    $query = "SELECT * FROM tb_user 
              WHERE username='$username' 
              AND password='$password' 
              AND status_aktif=1";

    $result = $conn->query($query);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        // Log aktivitas
        log_aktivitas($user['id_user'], 'Login ke sistem');

        // 🔥 REDIRECT BERDASARKAN ROLE
        if ($user['role'] === 'admin') {
            header('Location: /parkir_app/pages/admin/index.php');
        } elseif ($user['role'] === 'petugas') {
            header('Location: /parkir_app/pages/petugas/index.php');
        } elseif ($user['role'] === 'owner') {
            header('Location: /parkir_app/pages/owner/index.php');
        }
        exit();

        exit();
    }

    return false;
}

// Fungsi untuk logout
function logout()
{
    if (isset($_SESSION['id_user'])) {
        log_aktivitas($_SESSION['id_user'], 'Logout dari sistem');
    }
    session_destroy();
    return true;
}

// Fungsi untuk mengecek apakah user sudah login
function is_logged_in()
{
    return isset($_SESSION['id_user']);
}

// Fungsi untuk mengecek role
function check_role($allowed_roles)
{
    if (!is_logged_in()) {
        return false;
    }

    if (is_array($allowed_roles)) {
        return in_array($_SESSION['role'], $allowed_roles);
    }

    return $_SESSION['role'] === $allowed_roles;
}

// Fungsi untuk redirect jika tidak login
function require_login()
{
    if (!is_logged_in()) {
        header('Location: /parkir_app/login.php');
        exit();
    }
}

// Fungsi untuk redirect jika role tidak sesuai
function require_role($allowed_roles)
{
    require_login();

    if (!check_role($allowed_roles)) {
        header('Location: /parkir_app/index.php?error=Anda tidak memiliki akses ke halaman ini');
        exit();
    }
}

// Fungsi untuk log aktivitas
function log_aktivitas($id_user, $aktivitas)
{
    global $conn;

    $id_user = (int)$id_user;
    $aktivitas = escape_string($aktivitas);

    $query = "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
              VALUES ($id_user, '$aktivitas', NOW())";

    execute($query);
}

// Fungsi untuk menampilkan pesan alert
function show_alert($message, $type = 'info')
{
    echo '<div class="alert alert-' . htmlspecialchars($type) . ' alert-dismissible fade show" role="alert">';
    echo htmlspecialchars($message);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}

// Fungsi untuk redirect dengan pesan
function redirect($url, $message = '', $type = 'info')
{
    if (!empty($message)) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    header('Location: ' . $url);
    exit();
}

// Fungsi untuk mendapatkan pesan dari session
function get_message()
{
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}
