<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Modifier un événement";
include __DIR__ . '/../../includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Charger événement
$sql = $pdo->prepare("SELECT * FROM agenda WHERE id=?");
$sql->execute([$id]);
$event = $sql->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    echo "<div class='alert alert-danger'>Événement introuvable.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$message = "";
$types = ["Réunion", "Séance", "Mission", "Rendez-vous", "Formation"];

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $date_event = $_POST['date_event'];
    $heure_event = $_POST['heure_event'];
    $type_event = $_POST['type_event'];

    $update = $pdo->prepare("
        UPDATE agenda 
        SET titre=?, description=?, date_event=?, heure_event=?, type_event=?
        WHERE id=?
    ");

    $update->execute([$titre, $description, $date_event, $heure_event, $type_event, $id]);

    $message = "<div class='alert alert-success'>Événement mis à jour avec succès.</div>";
}
?>

<h3 class="text-success">✏ Modifier l’événement</h3>
<?= $message ?>

<form method="POST" class="card p-4 shadow-sm">

    <label>Titre</label>
    <input type="text" name="titre" class="form-control mb-3" required
           value="<?= htmlspecialchars($event['titre']); ?>">

    <label>Description</label>
    <textarea name="description" class="form-control mb-3"
              rows="3"><?= htmlspecialchars($event['description']); ?></textarea>

    <label>Date</label>
    <input type="date" name="date_event" class="form-control mb-3" required
           value="<?= $event['date_event']; ?>">

    <label>Heure</label>
    <input type="time" name="heure_event" class="form-control mb-3" required
           value="<?= $event['heure_event']; ?>">

    <label>Type</label>
    <select name="type_event" class="form-control mb-3">
        <?php foreach ($types as $t): ?>
            <option value="<?= $t ?>" <?php if($t == $event['type_event']) echo "selected"; ?>>
                <?= $t ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-success w-100">💾 Enregistrer</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
