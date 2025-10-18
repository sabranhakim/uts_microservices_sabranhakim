<?php
require_once 'index.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['isSuccess' => false, 'message' => 'Method not allowed']);
    exit;
}

$pdo = connect_db();

if (!isset($_POST['id'])) {
    echo json_encode(['isSuccess' => false, 'message' => 'ID tidak ditemukan']);
    exit;
}

$id = $_POST['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil dihapus']);
    } else {
        echo json_encode(['isSuccess' => false, 'message' => 'Data tidak ditemukan']);
    }
} catch (Exception $e) {
    echo json_encode(['isSuccess' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
