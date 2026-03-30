<?php
/**
 * Database Configuration
 * File konfigurasi koneksi ke database
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'parkir');

// Membuat koneksi ke database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Fungsi untuk escape string
function escape_string($string) {
    global $conn;
    return $conn->real_escape_string($string);
}

// Fungsi untuk query SELECT
function query($query) {
    global $conn;
    $result = $conn->query($query);

    if (!$result) {
        die("Query Error: " . $conn->error);
    }

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

// Fungsi untuk query INSERT/UPDATE/DELETE
function execute($query) {
    global $conn;
    $result = $conn->query($query);

    if (!$result) {
        return false;
    }

    return true;
}

// Fungsi untuk mendapatkan baris terakhir
function get_insert_id() {
    global $conn;
    return $conn->insert_id;
}

// Fungsi untuk jumlah baris yang terpengaruh
function affected_rows() {
    global $conn;
    return $conn->affected_rows;
}
?>
