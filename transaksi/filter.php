<?php
include_once "../config/database.php";

$tanggal = $_GET['tanggal'] ?? '';
$jenis   = $_GET['jenis'] ?? '';
$obat    = $_GET['obat'] ?? '';

$query = "SELECT t.*, o.nama_obat, u.nama
FROM transaksi_stok t
JOIN obat o ON t.obat_id=o.obat_id
JOIN users u ON t.user_id=u.user_id
WHERE 1=1";

if (!empty($tanggal)) {
    $query .= " AND DATE(t.tgl_transaksi)='$tanggal'";
}
if (!empty($jenis)) {
    $query .= " AND t.jenis_transaksi='$jenis'";
}
if (!empty($obat)) {
    $query .= " AND o.nama_obat LIKE '%$obat%'";
}

$query .= " ORDER BY t.tgl_transaksi DESC";

$result = mysqli_query($conn, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
mysqli_close($conn);
