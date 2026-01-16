    <?php
    include_once "../config/database.php";

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id > 0) {
        $query = mysqli_query($conn,
            "SELECT 
                o.*,
                k.nama_kategori
            FROM obat o
            JOIN kategori_obat k 
                ON o.kategori_id = k.kategori_id
            WHERE o.obat_id = '$id'"
        );

        if (mysqli_num_rows($query) > 0) {
            echo json_encode(mysqli_fetch_assoc($query));
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Data tidak ditemukan"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "ID tidak valid"]);
    }

    mysqli_close($conn);
