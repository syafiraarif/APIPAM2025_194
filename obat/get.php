<?php
include_once "../config/database.php";

$result = mysqli_query($conn,
"SELECT o.*, k.nama_kategori
 FROM obat o
 JOIN kategori_obat k ON o.kategori_id = k.kategori_id"
);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
mysqli_close($conn);
