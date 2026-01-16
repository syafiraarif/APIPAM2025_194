<?php
include_once "../config/database.php";

$result = mysqli_query($conn,
"SELECT t.*, o.nama_obat, u.nama
 FROM transaksi_stok t
 JOIN obat o ON t.obat_id = o.obat_id
 JOIN users u ON t.user_id = u.user_id
 ORDER BY t.tgl_transaksi DESC"
);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
mysqli_close($conn);
