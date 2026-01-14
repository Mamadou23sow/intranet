<?php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_admin();

$id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
if ($id > 0) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")
        ->execute([$id]);
}

header('Location: index.php');
exit;
