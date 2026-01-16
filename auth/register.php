<?php
include_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$nama = $data['nama'] ?? '';
$password = $data['password'] ?? '';

if ($username === '' || $nama === '' || $password === '') {
    http_response_code(400);
    echo json_encode(["message" => "Field tidak boleh kosong"]);
    exit;
}

if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode(["message" => "Password minimal 8 karakter"]);
    exit;
}

$cek = mysqli_query($conn,
    "SELECT user_id FROM users WHERE username='$username'"
);

if (mysqli_num_rows($cek) > 0) {
    http_response_code(409); 
    echo json_encode(["message" => "Username sudah digunakan"]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

if (mysqli_query($conn,
    "INSERT INTO users (username, password, nama)
     VALUES ('$username','$passwordHash','$nama')"
)) {
    echo json_encode(["message" => "User berhasil ditambahkan"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Gagal menambahkan user"]);
}
