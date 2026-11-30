<?php
// DELETE: hapus data berdasarkan id (POST form-data)
require_once '../koneksi/connection.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Gunakan method POST."]);
    exit;
}

$id = $_POST['id'] ?? '';

if ($id === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "id wajib diisi."]);
    exit;
}

try {
    $sql = 'DELETE FROM informasi WHERE id = ?';
    $qonnect = $database_connection->prepare($sql);
    $qonnect->execute([$id]);

    if ($qonnect->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Data dengan id tersebut tidak ditemukan."]);
        exit;
    }

    echo json_encode(["status" => "success", "message" => "Data berhasil dihapus."]);
} catch (PDOException $err) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menghapus data: " . $err->getMessage()]);
}
?>
