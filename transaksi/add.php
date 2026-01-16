<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['obat_id']) ||
    empty($data['jumlah']) ||
    empty($data['jenis_transaksi']) ||
    empty($data['user_id']) ||
    !is_numeric($data['jumlah'])
) {
    http_response_code(400);
    echo json_encode(["message" => "Data transaksi tidak valid"]);
    exit;
}

$obat   = (int)$data['obat_id'];
$jumlah = (int)$data['jumlah'];
$jenis  = strtoupper($data['jenis_transaksi']);
$ket    = $data['keterangan'] ?? '';
$user   = (int)$data['user_id'];

if (!in_array($jenis, ["MASUK", "KELUAR"])) {
    http_response_code(400);
    echo json_encode(["message" => "Jenis transaksi tidak valid"]);
    exit;
}

$stmtStok = $conn->prepare("SELECT stok FROM obat WHERE obat_id = ?");
$stmtStok->bind_param("i", $obat);
$stmtStok->execute();
$resStok = $stmtStok->get_result();

if ($resStok->num_rows == 0) {
    http_response_code(404);
    echo json_encode(["message" => "Obat tidak ditemukan"]);
    exit;
}

$stok = (int)$resStok->fetch_assoc()['stok'];

if ($jenis === "KELUAR" && $stok < $jumlah) {
    http_response_code(400);
    echo json_encode(["message" => "Stok tidak mencukupi"]);
    exit;
}

$stokBaru = ($jenis === "MASUK")
    ? $stok + $jumlah
    : $stok - $jumlah;

$conn->begin_transaction();

try {
    $stmtInsert = $conn->prepare(
        "INSERT INTO transaksi_stok
        (obat_id, jumlah, tgl_transaksi, jenis_transaksi, keterangan, user_id)
        VALUES (?, ?, NOW(), ?, ?, ?)"
    );
    $stmtInsert->bind_param("iissi", $obat, $jumlah, $jenis, $ket, $user);
    $stmtInsert->execute();

    $stmtUpdate = $conn->prepare(
        "UPDATE obat SET stok = ? WHERE obat_id = ?"
    );
    $stmtUpdate->bind_param("ii", $stokBaru, $obat);
    $stmtUpdate->execute();

    $conn->commit();

    echo json_encode(["message" => "Transaksi berhasil"]);

} catch (Exception $e) {

    $conn->rollback();

    http_response_code(500);
    echo json_encode([
        "message" => "Gagal transaksi",
        "error" => $e->getMessage()
    ]);
}
