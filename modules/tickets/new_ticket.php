<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

// Empêcher l'admin de créer un ticket
if ($_SESSION['user']['role'] === 'admin') {
    header("Location: admin_tickets.php");
    exit;
}

$page_title = "Créer un Ticket";
include __DIR__ . '/../../includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user']['id'];
    $titre      = trim($_POST['titre']);
    $desc       = trim($_POST['description']);
    $cat        = trim($_POST['categorie']);
    $priorite   = trim($_POST['priorite']);

    $sql = $pdo->prepare("INSERT INTO tickets (user_id, titre, description, categorie, priorite)
                          VALUES (?, ?, ?, ?, ?)");
    $sql->execute([$user_id, $titre, $desc, $cat, $priorite]);

    $message = "<div class='alert alert-success'>Ticket créé avec succès ✔</div>";
}
?>

<h2>Créer un Ticket IT</h2>

<?= $message ?>

<form method="POST" class="card p-4 shadow-sm">

<label>Titre</label>
<input type="text" name="titre" class="form-control mb-3" required>

<label>Description</label>
<textarea name="description" class="form-control mb-3" rows="4" required></textarea>

<label>Catégorie</label>
<select name="categorie" class="form-control mb-3">
    <option>Réseau</option>
    <option>Logiciel</option>
    <option>Matériel</option>
    <option>Imprimante</option>
    <option>Autre</option>
</select>

<label>Priorité</label>
<select name="priorite" class="form-control mb-3">
    <option value="normale">Normale</option>
    <option value="haute">Haute</option>
    <option value="critique">Critique</option>
</select>

<button class="btn btn-success w-100">Créer</button>

</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
