<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['nama_obat']) ||
    empty($data['kategori_id']) ||
    empty($data['satuan']) ||
    !is_numeric($data['stok']) ||   
    empty($data['tgl_kadaluarsa'])
) {
    http_response_code(400);
    echo json_encode(["message" => "Stok harus berupa angka"]);
    exit;
}

$nama = $data['nama_obat'];
$kategori = $data['kategori_id'];
$satuan = $data['satuan'];
$stok = $data['stok'];
$tgl = $data['tgl_kadaluarsa'];
$desk = $data['deskripsi'];

$query = "INSERT INTO obat
(nama_obat, kategori_id, satuan, stok, tgl_kadaluarsa, deskripsi)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("sisiss", $nama, $kategori, $satuan, $stok, $tgl, $desk);
$stmt->execute();

echo json_encode(["message" => "Obat berhasil ditambahkan"]);
