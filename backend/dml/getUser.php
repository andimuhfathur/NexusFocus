<?php
session_start();

include '../../backend/koneksi/koneksi.php';


header("Content-Type: application/json");


// ambil data JSON
$data = json_decode(file_get_contents("php://input"), true);

$pengirim = $data['pengirim'] ?? '';
$pesan = $data['pesan'] ?? '';
$id_user = $_SESSION['id_user'] ?? 0;

// fungsi kategori
function kategori($pesan) {
    $pesan = strtolower($pesan);

    if (strpos($pesan, 'tugas') !== false || strpos($pesan, 'dosen') !== false) {
        return 'akademik';
    } elseif (strpos($pesan, 'ibu') !== false || strpos($pesan, 'keluarga') !== false) {
        return 'keluarga';
    } else {
        return 'lainnya';
    }
}

$kategori = kategori($pesan);

// simpan ke database
$stmt = $koneksi->prepare("INSERT INTO chats (pengirim, pesan, kategori, id_user) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sss", $pengirim, $pesan, $kategori, $id_user);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}

?>