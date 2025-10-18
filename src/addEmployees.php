<?php
require_once 'index.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['isSuccess' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents("php://input"));
$pdo = connect_db();

// Validasi minimal ID dan nama
if (empty($data->name) || empty($data->posistion)) {
    echo json_encode(['isSuccess' => false, 'message' => 'Nama dan Posisi wajib diisi']);
    exit;
}

try {
     $stmt = $pdo->prepare("
        INSERT INTO employees (name, posistion, phone, email, address, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $success = $stmt->execute([
        $data->name,
        $data->posistion,
        $data->phone ?? '',
        $data->email ?? '',
        $data->address ?? ''
    ]);

    echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil diperbarui']);
} catch (PDOException $e) {
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal memperbarui data pegawai']);
}
