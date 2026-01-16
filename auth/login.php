<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$password = $data['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'"
);

if ($row = mysqli_fetch_assoc($query)) {
    if (password_verify($password, $row['password'])) {
        echo json_encode([
            "user_id" => $row['user_id'],
            "username" => $row['username'],
            "nama" => $row['nama']
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Password salah"]);
    }
} else {
    http_response_code(404);
    echo json_encode(["error" => "User tidak ditemukan"]);
}

mysqli_close($conn);
