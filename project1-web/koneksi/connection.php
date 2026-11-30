<?php
// Konfigurasi database (default XAMPP: user root, tanpa password)
$database_hostname = "localhost";
$database_username = "root";
$database_password = "";
$database_name     = "capcom_arsip";
$database_port     = "3306"; // sesuaikan dengan port MySQL di XAMPP kamu

try {
    $dsn = "mysql:host={$database_hostname};port={$database_port};dbname={$database_name};charset=utf8mb4";

    $database_connection = new PDO(
        $dsn,
        $database_username,
        $database_password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    // Respons pengujian (biarkan tetap jadi komentar kalau sudah berhasil)
    //echo "Koneksi Berhasil";

} catch (PDOException $e) {
    http_response_code(500);
    error_log("Database connection error: " . $e->getMessage());
    echo "<h1>Koneksi database gagal</h1>"
       . "<p>Pastikan MySQL di XAMPP menyala, <code>database.sql</code> sudah diimpor, "
       . "dan pengaturan di <code>koneksi/connection.php</code> sudah benar.</p>";
    exit;
}
?>
