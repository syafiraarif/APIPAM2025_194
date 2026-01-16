<?php
include_once "../config/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {

    $query = mysqli_query($conn,
        "SELECT 
            t.transaksi_id,
            t.obat_id,
            o.nama_obat,
            t.jumlah,
            t.tgl_transaksi,
            t.jenis_transaksi,
            t.keterangan,
            t.user_id,
            u.nama
        FROM transaksi_stok t
        JOIN obat o 
            ON t.obat_id = o.obat_id
        JOIN users u
            ON t.user_id = u.user_id
        WHERE t.transaksi_id = '$id'
        LIMIT 1"
    );

    if (mysqli_num_rows($query) > 0) {
        echo json_encode(mysqli_fetch_assoc($query));
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Data transaksi tidak ditemukan"]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "ID transaksi tidak valid"]);
}

mysqli_close($conn);
