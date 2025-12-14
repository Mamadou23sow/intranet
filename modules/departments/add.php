<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $desc = isset($_POST['description']) ? trim($_POST['description']) : '';

    if (empty($nom)) {
        $message = "Le nom est obligatoire.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO departments (nom, description) VALUES (?, ?)");
        $stmt->execute([$nom, $desc]);
        header("Location: index.php?added=1");
        exit;
    }
}

$page_title = "Ajouter département";
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>➕ Ajouter un département</h3>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="card p-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control mb-2" required>

        <label>Description</label>
        <textarea name="description" class="form-control mb-3"></textarea>

        <button class="btn btn-success">Enregistrer</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
