<?php
include_once "../config/database.php";

$result = mysqli_query($conn, "SELECT * FROM kategori_obat");
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $row['kategori_id'] = (int)$row['kategori_id'];
    $data[] = $row;
}

echo json_encode($data);
mysqli_close($conn);
