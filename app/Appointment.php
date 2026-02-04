<?php

class Appointment
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(
        int $patientId,
        int $doctorId,
        string $datetime,
        ?string $reason = null
    ): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO appointments (patient_id, doctor_id, appointment_datetime, reason)
             VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$patientId, $doctorId, $datetime, $reason]);
    }

    public function getAllWithNames(): array
    {
        $sql = "SELECT a.id,
                       a.appointment_datetime,
                       a.reason,
                       p.name   AS patient_name,
                       d.name   AS doctor_name
                FROM appointments a
                JOIN patients p ON p.id = a.patient_id
                JOIN doctors  d ON d.id = a.doctor_id
                ORDER BY a.appointment_datetime DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
{
    $sql = "SELECT a.id,
                   a.patient_id,
                   a.doctor_id,
                   a.appointment_datetime,
                   a.reason
            FROM appointments a
            WHERE a.id = ?
            LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

public function update(
    int $id,
    int $patientId,
    int $doctorId,
    string $datetime,
    ?string $reason = null
): bool {
    $sql = "UPDATE appointments
            SET patient_id = ?, doctor_id = ?, appointment_datetime = ?, reason = ?
            WHERE id = ?
            LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([$patientId, $doctorId, $datetime, $reason, $id]);
}
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM appointments WHERE id = ? LIMIT 1");
        return $stmt->execute([$id]);
    }
}
