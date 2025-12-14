<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$id = $_GET['id'];
$page_title = "Détails évènement";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->prepare("
    SELECT a.*, u.nom, u.email 
    FROM agenda a
    JOIN users u ON a.user_id = u.id
    WHERE a.id=?
");
$sql->execute([$id]);
$ev = $sql->fetch(PDO::FETCH_ASSOC);

if (!$ev) {
    echo "<div class='alert alert-danger'>Évènement introuvable</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<h3 style="color:#0F7D18;">📄 Détails de l'évènement</h3>

<div class="card p-4">
    <p><strong>Titre :</strong> <?= $ev['titre'] ?></p>
    <p><strong>Description :</strong><br><?= nl2br($ev['description']) ?></p>
    <p><strong>Date :</strong> <?= $ev['date_event'] ?></p>
    <p><strong>Heure :</strong> <?= $ev['heure_event'] ?></p>
    <p><strong>Type :</strong> <?= $ev['type_event'] ?></p>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
