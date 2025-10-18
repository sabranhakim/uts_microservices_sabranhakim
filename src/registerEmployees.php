<?php
require_once 'index.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['isSuccess' => false, 'message' => 'Method not allowed']);
    exit;
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput);

if (!$data || !isset($data->username) || !isset($data->password) || !isset($data->email)) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Invalid input data',
        'rawInput' => $rawInput
    ]);
    exit;
}

$username = trim($data->username);
$password = password_hash(trim($data->password), PASSWORD_DEFAULT);
$email = trim($data->email);

try {
    $pdo = connect_db();

    // Cek username sudah ada atau belum
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->fetch()) {
        echo json_encode(['isSuccess' => false, 'message' => 'Username already exists']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $email]);

    echo json_encode(['isSuccess' => true, 'message' => 'Registration successful']);
} catch (PDOException $e) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Registration failed: ' . $e->getMessage()
    ]);
}
