<?php
/**
 * Database Configuration
 * File konfigurasi koneksi ke database
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_parking');

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");


// ============================
// FUNCTION
// ============================

// Escape string
function escape_string($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

// Query SELECT
function query($query) {
    global $conn;

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// Query INSERT, UPDATE, DELETE
function execute($query) {
    global $conn;

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    return true;
}

// Mendapatkan ID terakhir
function get_insert_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

// Jumlah baris terpengaruh
function affected_rows() {
    global $conn;
    return mysqli_affected_rows($conn);
}
?>