<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Empêcher un admin de se supprimer lui-même
if ($_SESSION['user']['id'] == $id) {
    die("Vous ne pouvez pas supprimer votre propre compte !");
}

if ($id > 0) {
    $sql = $pdo->prepare("DELETE FROM users WHERE id=?");
    $sql->execute([$id]);
}

// Retour à la liste
header("Location: list_user.php");
exit;
