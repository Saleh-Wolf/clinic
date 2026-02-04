<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Patient.php';

$db      = new Database();
$pdo     = $db->getConnection();
$patient = new Patient($pdo);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $patient->delete($id);
}

// بعد الحذف ارجع لقائمة المرضى
header('Location: patients.php');
exit;
