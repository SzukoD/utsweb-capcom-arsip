<?php
// READ: tampilkan semua data, atau satu data bila ada ?id=
require_once '../koneksi/connection.php';
header('Content-Type: application/json; charset=utf-8');

try {
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $sql = 'SELECT * FROM informasi WHERE id = ?';
        $qonnect = $database_connection->prepare($sql);
        $qonnect->execute([$_GET['id']]);
        $row = $qonnect->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Data dengan id tersebut tidak ditemukan."]);
            exit;
        }
        echo json_encode($row);
        exit;
    }

    $sql = 'SELECT * FROM informasi ORDER BY penjualan_juta DESC';
    $qonnect = $database_connection->prepare($sql);
    $qonnect->execute();

    $data = array();
    while ($row = $qonnect->fetch(PDO::FETCH_ASSOC)) {
        array_push($data, $row);
    }

    echo json_encode($data);
} catch (PDOException $err) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Tidak dapat memuat database $database_name: " . $err->getMessage()]);
}
?>
