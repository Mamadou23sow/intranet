<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$id = $_GET['id'];
$page_title = "Détails Workflow";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->prepare("
    SELECT w.*, u.nom, u.email 
    FROM workflows w 
    JOIN users u ON w.user_id = u.id
    WHERE w.id=?
");
$sql->execute([$id]);
$w = $sql->fetch(PDO::FETCH_ASSOC);

if (!$w) {
    echo "<div class='alert alert-danger'>Workflow introuvable.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<h3 style="color:#0F7D18;">📄 Workflow #<?= $w['id'] ?></h3>

<div class="card p-4 mt-3">

    <p><strong>Utilisateur :</strong> <?= $w['nom'] ?> (<?= $w['email'] ?>)</p>
    <p><strong>Type :</strong> <?= $w['type'] ?></p>
    <p><strong>Description :</strong><br><?= nl2br($w['description']) ?></p>
    <p><strong>Statut :</strong> <?= $w['statut'] ?></p>
    <p><strong>Date :</strong> <?= $w['date_creation'] ?></p>

</div>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>

<h4 class="mt-4">🛠 Actions administrateur</h4>

<form method="POST" action="update_status.php" class="card p-3">
    <input type="hidden" name="id" value="<?= $w['id'] ?>">

    <label>Nouveau statut</label>
    <select name="statut" class="form-control mb-3">
        <option value="soumis">Soumis</option>
        <option value="en cours">En cours</option>
        <option value="validé">Validé</option>
        <option value="rejeté">Rejeté</option>
    </select>

    <button class="btn btn-success w-100">Mettre à jour</button>
</form>

<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
