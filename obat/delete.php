<?php
include_once "../config/database.php";

$id = intval($_GET['id']);

$res = mysqli_query(
    $conn,
    "DELETE FROM obat WHERE obat_id = $id"
);

if ($res && mysqli_affected_rows($conn) > 0) {
    echo json_encode([
        "success" => true,
        "message" => "Obat & seluruh transaksi berhasil dihapus"
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Gagal menghapus obat",
        "error" => mysqli_error($conn)
    ]);
}

mysqli_close($conn);
