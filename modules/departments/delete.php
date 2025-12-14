<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo->prepare("DELETE FROM departments WHERE id=?")->execute([$id]);

header("Location: index.php?deleted=1");
exit;
