<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = $pdo->prepare("DELETE FROM tickets WHERE id=?");
$sql->execute([$id]);

header("Location: admin_tickets.php");
exit;
