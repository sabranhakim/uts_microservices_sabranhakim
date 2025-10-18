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

if (!$data || empty($data->username) || empty($data->password)) {
    echo json_encode(['isSuccess' => false, 'message' => 'Username dan password wajib diisi']);
    exit;
}

$username = trim($data->username);
$password = trim($data->password);

try {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        echo json_encode([
            'isSuccess' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username']
            ]
        ]);
    } else {
        echo json_encode(['isSuccess' => false, 'message' => 'Username atau password salah']);
    }
} catch (Exception $e) {
    echo json_encode(['isSuccess' => false, 'message' => 'Kesalahan server: ' . $e->getMessage()]);
}
