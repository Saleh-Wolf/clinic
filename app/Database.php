
<?php

class Database
{
    private string $host = 'localhost';
    private string $db   = 'clinic_db'; // اسم الداتا بيز
    private string $user = 'root';
    private string $pass = '';
    private ?PDO $pdo   = null;

    public function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('DB Error: ' . $e->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}





