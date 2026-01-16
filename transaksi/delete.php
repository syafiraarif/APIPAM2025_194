<?php
include_once "../config/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo json_encode(["success" => false, "message" => "ID tidak valid"]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT obat_id, jumlah, jenis_transaksi 
     FROM transaksi_stok 
     WHERE transaksi_id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Transaksi tidak ditemukan"]);
    exit;
}

$data = $res->fetch_assoc();
$obat   = (int)$data['obat_id'];
$jumlah = (int)$data['jumlah'];
$jenis  = $data['jenis_transaksi'];

$stmtStok = $conn->prepare("SELECT stok FROM obat WHERE obat_id = ?");
$stmtStok->bind_param("i", $obat);
$stmtStok->execute();
$stok = (int)$stmtStok->get_result()->fetch_assoc()['stok'];

$stokBaru = ($jenis === "MASUK")
    ? $stok - $jumlah
    : $stok + $jumlah;

$conn->begin_transaction();

try {
    $stmtUpdate = $conn->prepare(
        "UPDATE obat SET stok = ? WHERE obat_id = ?"
    );
    $stmtUpdate->bind_param("ii", $stokBaru, $obat);
    $stmtUpdate->execute();

    $stmtDelete = $conn->prepare(
        "DELETE FROM transaksi_stok WHERE transaksi_id = ?"
    );
    $stmtDelete->bind_param("i", $id);
    $stmtDelete->execute();

    $conn->commit();

    echo json_encode(["success" => true, "message" => "Transaksi dihapus & stok dikembalikan"]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["success" => false, "message" => "Gagal hapus transaksi"]);
}

mysqli_close($conn);
