<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doc) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';

    if ($titre === '') {
        $errors[] = "Le titre est requis.";
    }

    if (empty($errors)) {
        $upd = $pdo->prepare("UPDATE documents SET titre=?, categorie=? WHERE id=?");
        $upd->execute([$titre, $categorie, $id]);

        header('Location: index.php?updated=1');
        exit;
    }
}

$page_title = "Modifier document";
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>✏️ Modifier le document</h3>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" class="card p-3">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control"
                   value="<?= htmlspecialchars($doc['titre']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <input type="text" name="categorie" class="form-control"
                   value="<?= htmlspecialchars($doc['categorie']); ?>">
        </div>

        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
