<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Créer un événement";
include __DIR__ . '/../../includes/header.php';

$message = "";
$types = ["Réunion", "Séance", "Mission", "Rendez-vous", "Formation"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $date_event = $_POST['date_event'];
    $heure_event = $_POST['heure_event'];
    $type_event = $_POST['type_event'];

    $sql = $pdo->prepare("
        INSERT INTO agenda (user_id, titre, description, date_event, heure_event, type_event)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $sql->execute([$_SESSION['user']['id'], $titre, $description, $date_event, $heure_event, $type_event]);

    $message = "<div class='alert alert-success'>Événement créé avec succès.</div>";
}
?>

<h3 style="color:#0F7D18;">➕ Créer un événement</h3>
<?= $message ?>

<form method="POST" class="card p-4 shadow-sm">

    <label>Titre</label>
    <input type="text" name="titre" class="form-control mb-3" required>

    <label>Description</label>
    <textarea name="description" class="form-control mb-3" rows="3"></textarea>

    <label>Date</label>
    <input type="date" name="date_event" class="form-control mb-3" required>

    <label>Heure</label>
    <input type="time" name="heure_event" class="form-control mb-3" required>

    <label>Type</label>
    <select name="type_event" class="form-control mb-3">
        <?php foreach($types as $t): ?>
            <option value="<?= $t ?>"><?= $t ?></option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-success w-100">Créer</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
