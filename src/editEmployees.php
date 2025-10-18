<?php
require_once 'index.php';
error_reporting(0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

// Ambil raw JSON
$raw = file_get_contents("php://input");
$data = json_decode($raw);

// Fallback ke $_POST jika bukan JSON
if (!$data) {
    $data = (object) $_POST;
}

// Validasi input
if (!isset($data->name)) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Invalid input data',
        'raw' => $raw
    ]);
    exit;
}

$pdo = connect_db();

try {
    $stmt = $pdo->prepare("
        UPDATE employees 
        SET name = ?, posistion = ?, phone = ?, email = ?, address = ?, updated_at = NOW()
        WHERE id = ?
    ");
    $success = $stmt->execute([
        $data->name,
        $data->posistion,
        $data->phone ?? '',
        $data->email ?? '',
        $data->address ?? '',
        $data->id
    ]);

    echo json_encode([
        'isSuccess' => $success,
        'message' => $success ? 'Data employees berhasil diperbarui' : 'Gagal memperbarui data'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
