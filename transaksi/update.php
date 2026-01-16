<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$id     = (int)$data['transaksi_id'];
$obat   = (int)$data['obat_id'];
$jumlahBaru = (int)$data['jumlah'];
$jenisBaru  = strtoupper($data['jenis_transaksi']);
$ket    = $data['keterangan'];
$user   = (int)$data['user_id'];

$stmtOld = $conn->prepare(
    "SELECT jumlah, jenis_transaksi 
     FROM transaksi_stok 
     WHERE transaksi_id = ?"
);
$stmtOld->bind_param("i", $id);
$stmtOld->execute();
$old = $stmtOld->get_result()->fetch_assoc();

$jumlahLama = (int)$old['jumlah'];
$jenisLama  = $old['jenis_transaksi'];

$stmtStok = $conn->prepare("SELECT stok FROM obat WHERE obat_id = ?");
$stmtStok->bind_param("i", $obat);
$stmtStok->execute();
$stok = (int)$stmtStok->get_result()->fetch_assoc()['stok'];

$stok = ($jenisLama === "MASUK")
    ? $stok - $jumlahLama
    : $stok + $jumlahLama;

$stokBaru = ($jenisBaru === "MASUK")
    ? $stok + $jumlahBaru
    : $stok - $jumlahBaru;

if ($stokBaru < 0) {
    echo json_encode(["success" => false, "message" => "Stok tidak mencukupi"]);
    exit;
}

$conn->begin_transaction();

try {
    $stmtUpdateStok = $conn->prepare(
        "UPDATE obat SET stok = ? WHERE obat_id = ?"
    );
    $stmtUpdateStok->bind_param("ii", $stokBaru, $obat);
    $stmtUpdateStok->execute();

    $stmtUpdateTransaksi = $conn->prepare(
        "UPDATE transaksi_stok SET 
            jumlah = ?, 
            jenis_transaksi = ?, 
            keterangan = ?, 
            user_id = ?
         WHERE transaksi_id = ?"
    );
    $stmtUpdateTransaksi->bind_param(
        "issii",
        $jumlahBaru,
        $jenisBaru,
        $ket,
        $user,
        $id
    );
    $stmtUpdateTransaksi->execute();

    $conn->commit();

    echo json_encode(["success" => true, "message" => "Transaksi & stok berhasil diupdate"]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["success" => false, "message" => "Gagal update transaksi"]);
}

mysqli_close($conn);
