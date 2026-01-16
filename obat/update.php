<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['obat_id'];
$nama = $data['nama_obat'];
$kategori = $data['kategori_id'];
$satuan = $data['satuan'];
$tgl = $data['tgl_kadaluarsa'];
$desk = $data['deskripsi'];

mysqli_query($conn,
"UPDATE obat SET
 nama_obat='$nama',
 kategori_id='$kategori',
 satuan='$satuan',
 tgl_kadaluarsa='$tgl',
 deskripsi='$desk'
 WHERE obat_id='$id'"
);

echo json_encode(["message" => "Obat berhasil diupdate"]);
mysqli_close($conn);
