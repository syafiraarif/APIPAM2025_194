<?php
header("Content-Type: application/json");
include_once "../config/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "ID tidak valid"]);
    exit;
}

$cek = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM obat WHERE kategori_id = $id"
);

$row = mysqli_fetch_assoc($cek);

if ($row['total'] > 0) {
    http_response_code(409); 
    echo json_encode([
        "message" => "Kategori tidak bisa dihapus karena masih digunakan oleh obat"
    ]);
    exit;
}

$hapus = mysqli_query(
    $conn,
    "DELETE FROM kategori_obat WHERE kategori_id = $id"
);

if (mysqli_affected_rows($conn) > 0) {
    echo json_encode([
        "message" => "Kategori berhasil dihapus"
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "message" => "Kategori tidak ditemukan"
    ]);
}

mysqli_close($conn);
