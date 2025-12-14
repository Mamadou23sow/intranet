<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM departments WHERE id=?");
$stmt->execute([$id]);
$dep = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dep) die("Département introuvable");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $desc = trim($_POST['description']);
    $pdo->prepare("UPDATE departments SET nom=?, description=? WHERE id=?")
        ->execute([$nom, $desc, $id]);
    header("Location: index.php?updated=1");
    exit;
}

$page_title = "Modifier département";
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>✏ Modifier département</h3>

    <form method="post" class="card p-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control mb-2"
               value="<?php echo htmlspecialchars($dep['nom']); ?>" required>

        <label>Description</label>
        <textarea name="description" class="form-control mb-3"><?php echo htmlspecialchars($dep['description']); ?></textarea>

        <button class="btn btn-primary">Mettre à jour</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
