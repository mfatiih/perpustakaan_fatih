<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$conn = new mysqli('db', 'user_perpus', 'userpassword', 'db_perpustakaan');


if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Error: " . $conn->connect_error]);
    exit();
}


$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($input['judul'])) {
    $judul   = $input['judul'];
    $penulis = $input['penulis'];
    $tahun   = $input['tahun'];

    $sql = "INSERT INTO buku (judul, penulis, tahun) VALUES ('$judul', '$penulis', '$tahun')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Buku berhasil ditambahkan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal: " . $conn->error]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM buku ORDER BY id DESC");
    $buku = [];
    while($row = $result->fetch_assoc()) {
        $buku[] = $row;
    }
    echo json_encode($buku);
    exit();
}
?>