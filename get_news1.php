<?php
header('Content-Type: application/json');

// 1. Koneksi ke Database
$host = "localhost";
$user = "root"; // Default XAMPP
$pass = "";     // Default XAMPP
$db   = "pb"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

// 2. Ambil Data
$sql = "SELECT * FROM `isi berita` ORDER BY waktu DESC";
$result = $conn->query($sql);

$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// 3. Kirim sebagai JSON
echo json_encode($data);

$conn->close();
?>