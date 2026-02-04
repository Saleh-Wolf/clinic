<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Appointment.php';

$db  = new Database();
$pdo = $db->getConnection();
$app = new Appointment($pdo);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $app->delete($id);
}

header('Location: appointments.php');
exit;
?>