<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = $pdo->prepare("SELECT * FROM tickets WHERE id=?");
$sql->execute([$id]);
$ticket = $sql->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    die("Ticket introuvable.");
}

if (!empty($_POST['statut'])) {
    $new = $_POST['statut'];

    $update = $pdo->prepare("UPDATE tickets SET statut=? WHERE id=?");
    $update->execute([$new, $id]);

    header("Location: view_ticket.php?id=$id");
    exit;
}

$page_title = "Modifier Statut";
include __DIR__ . '/../../includes/header.php';
?>

<h3>Modifier le statut du Ticket #<?= $ticket['id'] ?></h3>

<form method="POST" class="card p-4 mt-3">

<label>Nouveau statut :</label>
<select name="statut" class="form-control mb-3">
<option value="ouvert">Ouvert</option>
<option value="en cours">En cours</option>
<option value="résolu">Résolu</option>
<option value="fermé">Fermé</option>
</select>

<button class="btn btn-warning">Mettre à jour</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
