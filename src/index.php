<?php
$host = "db";
$db   = "db_smartedu";
$user = "root";
$pass = "root123";

function connect_db() {
    global $host, $db, $user, $pass;
    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        //echo "Connected successfully";
        return $pdo;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        exit;
    }
}

// 🟢 panggil fungsinya di sini
//connect_db();
