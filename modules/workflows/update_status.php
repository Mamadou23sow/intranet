<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = $_POST['id'];
$statut = $_POST['statut'];

$sql = $pdo->prepare("UPDATE workflows SET statut=?, date_update=NOW() WHERE id=?");
$sql->execute([$statut, $id]);

header("Location: view_workflows.php?id=" . $id);
exit;
