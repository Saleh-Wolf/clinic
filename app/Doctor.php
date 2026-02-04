<?php

class Doctor
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(string $name, string $phone, ?string $email = null, ?string $specialty = null): bool
    {
        // منع تكرار رقم الهاتف
        $check = $this->pdo->prepare(
            "SELECT id FROM doctors WHERE phone = ? LIMIT 1"
        );
        $check->execute([$phone]);
        if ($check->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO doctors (name, phone, email, specialty)
             VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $phone, $email, $specialty]);
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id, name, phone, email, specialty, created_at
             FROM doctors
             ORDER BY id DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, name, phone, email, specialty, created_at
             FROM doctors
             WHERE id = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function update(int $id, string $name, string $phone, ?string $email = null, ?string $specialty = null): bool
    {
        $check = $this->pdo->prepare(
            "SELECT id FROM doctors WHERE phone = ? AND id <> ? LIMIT 1"
        );
        $check->execute([$phone, $id]);
        if ($check->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "UPDATE doctors
             SET name = ?, phone = ?, email = ?, specialty = ?
             WHERE id = ?
             LIMIT 1"
        );

        return $stmt->execute([$name, $phone, $email, $specialty, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM doctors WHERE id = ? LIMIT 1"
        );
        return $stmt->execute([$id]);
    }
}
