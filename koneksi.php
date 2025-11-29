<?php
/**
 * File koneksi database untuk UMKM
 * Menghubungkan PHP dengan MySQL database umkm_db
 */

// Konfigurasi database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'umkm_db';

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset untuk mendukung karakter UTF-8
mysqli_set_charset($koneksi, "utf8mb4");

// Opsi: Set timezone (sesuaikan dengan kebutuhan)
date_default_timezone_set('Asia/Jakarta');

/**
 * Fungsi untuk membersihkan input dari SQL Injection
 * @param mysqli $koneksi - koneksi database
 * @param string $input - input yang akan dibersihkan
 * @return string - input yang sudah aman
 */
function bersihkan_input($koneksi, $input) {
    return mysqli_real_escape_string($koneksi, htmlspecialchars(trim($input)));
}

/**
 * Fungsi untuk menampilkan error dengan format yang baik
 * @param string $pesan - pesan error
 */
function tampilkan_error($pesan) {
    return "<div class='alert alert-danger' role='alert'>
                <strong>Error:</strong> $pesan
            </div>";
}

// Jika Anda ingin menggunakan PDO (opsional), uncomment kode di bawah:
/*
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
*/

?>