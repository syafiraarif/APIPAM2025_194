<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$nama = $data['nama_kategori'];
$desk = $data['deskripsi'];

mysqli_query($conn,
    "INSERT INTO kategori_obat (nama_kategori, deskripsi)
     VALUES ('$nama','$desk')"
);

echo json_encode(["message" => "Kategori berhasil ditambahkan"]);
mysqli_close($conn);
