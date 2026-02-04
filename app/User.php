<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function register(string $name, string $phone, string $email, string $password): bool
    {
        // هل الاسم أو الإيميل مستخدم؟
        $check = $this->pdo->prepare(
            "SELECT id FROM users WHERE email = ? OR name = ? LIMIT 1"
        );
        $check->execute([$email, $name]);
        if ($check->fetch()) {
            return false;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT); // تشفير الباسورد [web:54][web:60]

        $stmt = $this->pdo->prepare(
            "INSERT INTO users (name, phone, email, password, type)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $phone, $email, $hashed, 'user']);
    }

    public function login(string $name, string $password): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE name = ? LIMIT 1");
        $stmt->execute([$name]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) { // مقارنة مع الهاش [web:60]
            return $user;
        }
        return null;
    }
}
