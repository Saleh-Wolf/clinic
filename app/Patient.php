<?php

class Patient
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(string $name, string $phone, ?string $email = null): bool
    {
        // نتأكد إن المريض مش مكرر بالهاتف
        $check = $this->pdo->prepare("SELECT id FROM patients WHERE phone = ? LIMIT 1");
        $check->execute([$phone]);
        if ($check->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO patients (name, phone, email) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$name, $phone, $email]);
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM patients ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
{
    $stmt = $this->pdo->prepare(
        "SELECT id, name, phone, email, created_at
         FROM patients
         WHERE id = ?
         LIMIT 1"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

public function update(int $id, string $name, string $phone, ?string $email = null): bool
{
    // تأكد إن رقم التليفون مش مكرر لمريض آخر
    $check = $this->pdo->prepare(
        "SELECT id FROM patients WHERE phone = ? AND id <> ? LIMIT 1"
    );
    $check->execute([$phone, $id]);
    if ($check->fetch()) {
        return false;
    }

    $stmt = $this->pdo->prepare(
        "UPDATE patients
         SET name = ?, phone = ?, email = ?
         WHERE id = ?
         LIMIT 1"
    );

    return $stmt->execute([$name, $phone, $email, $id]);
}
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM patients WHERE id = ? LIMIT 1");
        return $stmt->execute([$id]);
    }
}
