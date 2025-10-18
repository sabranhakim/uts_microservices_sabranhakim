<?php
require_once 'index.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$pdo = connect_db();
$stmt = $pdo->query("SELECT * FROM employees");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($data) {
    echo json_encode([
        'isSuccess' => true,
        'message' => 'Data employees berhasil diambil',
        'data' => $data
    ]);
} else {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Data employees kosong',
        'data' => null
    ]);
}