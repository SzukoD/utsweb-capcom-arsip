<?php
// CREATE + UPDATE dalam satu file:
//   id kosong  -> INSERT (data baru)
//   id terisi  -> UPDATE (ubah data yang ada)
require_once '../koneksi/connection.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Gunakan method POST."]);
    exit;
}

$id             = $_POST['id']             ?? '';
$judul          = trim($_POST['judul']          ?? '');
$genre          = trim($_POST['genre']          ?? '');
$tahun_debut    = $_POST['tahun_debut']    ?? '';
$entri_terbaru  = trim($_POST['entri_terbaru']  ?? '');
$judul_terlaris = trim($_POST['judul_terlaris'] ?? '');
$penjualan_juta = $_POST['penjualan_juta'] ?? '';
$deskripsi      = trim($_POST['deskripsi']      ?? '');

// Validasi sederhana
if ($judul === '' || $genre === '' || $tahun_debut === '' || $judul_terlaris === '' || $penjualan_juta === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "judul, genre, tahun_debut, judul_terlaris, dan penjualan_juta wajib diisi."]);
    exit;
}
if (!ctype_digit((string)$tahun_debut) || !is_numeric($penjualan_juta)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "tahun_debut harus angka bulat dan penjualan_juta harus angka."]);
    exit;
}

try {
    if (!empty($id)) {
        // kalau id tidak kosong, update
        $sql = 'UPDATE informasi
                SET judul = ?, genre = ?, tahun_debut = ?, entri_terbaru = ?,
                    judul_terlaris = ?, penjualan_juta = ?, deskripsi = ?
                WHERE id = ?';
        $qonnect = $database_connection->prepare($sql);
        $qonnect->execute([$judul, $genre, $tahun_debut, $entri_terbaru, $judul_terlaris, $penjualan_juta, $deskripsi, $id]);

        echo json_encode(["status" => "success", "message" => "Data berhasil diubah.", "id" => (int)$id]);
    } else {
        // kalau kosong, insert
        $sql = 'INSERT INTO informasi
                (judul, genre, tahun_debut, entri_terbaru, judul_terlaris, penjualan_juta, deskripsi)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $qonnect = $database_connection->prepare($sql);
        $qonnect->execute([$judul, $genre, $tahun_debut, $entri_terbaru, $judul_terlaris, $penjualan_juta, $deskripsi]);

        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "Data berhasil ditambahkan.", "id" => (int)$database_connection->lastInsertId()]);
    }
} catch (PDOException $err) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data: " . $err->getMessage()]);
}
?>
