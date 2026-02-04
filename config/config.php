<?php

$connection = [
    'host'     => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'clinic_db', // راجع اسم الداتا بيز صح؟ clinic_db ولا clinc_db
];

try {
    $pdo = new PDO(
        "mysql:host={$connection['host']};dbname={$connection['database']};charset=utf8mb4",
        $connection['username'],
        $connection['password']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('DB Error: ' . $e->getMessage());
}
