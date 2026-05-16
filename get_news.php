<?php
header('Content-Type: application/json');

// 1. Koneksi ke Database
$host = "localhost";
$user = "root"; // Default XAMPP
$pass = "";     // Default XAMPP
$db   = "berita"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

// 2. Ambil Data
// Pastikan ada kolom 'tags' di dalam SELECT
$sql = "SELECT id, judul, kategori, gambar, deskripsi, waktu, tags FROM berita ORDER BY waktu DESC";
$result = $conn->query($sql);

$news = [];
while($row = $result->fetch_assoc()) {
    $news[] = $row;
}
echo json_encode($news); // Kirim ke HTML/JS

$conn->close();
?>