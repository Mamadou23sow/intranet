<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Détails Ticket";
include __DIR__ . '/../../includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = $pdo->prepare("SELECT tickets.*, users.nom FROM tickets 
                      JOIN users ON tickets.user_id = users.id 
                      WHERE tickets.id=?");
$sql->execute([$id]);
$ticket = $sql->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    echo "<div class='alert alert-danger'>Ticket introuvable.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Sécurité : un user ne peut voir que ses tickets
if ($_SESSION['user']['role'] != 'admin' && $ticket['user_id'] != $_SESSION['user']['id']) {
    echo "<div class='alert alert-danger'>Accès refusé.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<h2>🔎 Ticket #<?= $ticket['id'] ?></h2>

<div class="card p-4">

    <p><strong>Titre :</strong> <?= htmlspecialchars($ticket['titre']) ?></p>
    <p><strong>Description :</strong><br><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
    <p><strong>Catégorie :</strong> <?= $ticket['categorie'] ?></p>
    <p><strong>Priorité :</strong> <?= $ticket['priorite'] ?></p>
    <p><strong>Statut :</strong> <span class="badge bg-success"><?= $ticket['statut'] ?></span></p>
    <p><strong>Créé par :</strong> <?= $ticket['nom'] ?></p>
    <p><strong>Date :</strong> <?= $ticket['date_creation'] ?></p>

</div>

<?php if ($_SESSION['user']['role'] == 'admin'): ?>
    <a href="update_status.php?id=<?= $ticket['id'] ?>" class="btn btn-warning mt-3">Modifier le statut</a>
    <a href="delete_ticket.php?id=<?= $ticket['id'] ?>" class="btn btn-danger mt-3">Supprimer</a>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
