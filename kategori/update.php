<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['kategori_id'];
$nama = $data['nama_kategori'];
$desk = $data['deskripsi'];

mysqli_query($conn,
    "UPDATE kategori_obat
     SET nama_kategori='$nama', deskripsi='$desk'
     WHERE kategori_id='$id'"
);

echo json_encode(["message" => "Kategori berhasil diupdate"]);
mysqli_close($conn);
