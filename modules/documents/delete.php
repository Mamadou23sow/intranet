<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$sql = $pdo->prepare("SELECT fichier FROM documents WHERE id=?");
$sql->execute([$id]);
$doc = $sql->fetch();

if ($doc) {
    $uploadsDir = __DIR__ . '/../../uploads/documents/';
    $path = realpath($uploadsDir . $doc['fichier']);
    if ($path && strpos($path, realpath($uploadsDir)) === 0) {
        if (file_exists($path)) unlink($path);
    }
    $pdo->prepare("DELETE FROM documents WHERE id=?")->execute([$id]);
}

header("Location: index.php?deleted=1");
exit;
