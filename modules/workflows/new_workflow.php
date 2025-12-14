<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user_id = $_SESSION['user']['id'];
$page_title = "Nouvelle demande";
include __DIR__ . '/../../includes/header.php';

$message = "";
$types = [
    "Demande de document",
    "Demande de mission",
    "Demande d'achat",
    "Demande de congés",
    "Demande accès informatique"
];

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $type = $_POST['type'];
    $description = $_POST['description'];

    $sql = $pdo->prepare("INSERT INTO workflows (user_id, type, description) VALUES (?, ?, ?)");
    $sql->execute([$user_id, $type, $description]);

    $message = "<div class='alert alert-success'>Workflow soumis avec succès.</div>";
}
?>

<h3 class="mb-3" style="color:#0F7D18;">➕ Nouvelle demande</h3>
<?php echo $message; ?>

<form method="POST" class="card p-4 shadow-sm">

    <label>Type de demande</label>
    <select name="type" class="form-control mb-3" required>
        <?php foreach($types as $t): ?>
            <option value="<?= $t ?>"><?= $t ?></option>
        <?php endforeach; ?>
    </select>

    <label>Description</label>
    <textarea name="description" class="form-control mb-3" rows="4" required></textarea>

    <button class="btn btn-success w-100">Soumettre</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
