<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = 'Modifier annonce';
include __DIR__ . '/../../includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>ID invalide.</div></div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM announcements WHERE id = ?');
$stmt->execute([$id]);
$ann = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$ann) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Annonce introuvable.</div></div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $published = isset($_POST['published']) ? 1 : 0;

    if (empty($title)) {
        $message = '<div class="alert alert-danger">Le titre est requis.</div>';
    } else {
        $u = $pdo->prepare('UPDATE announcements SET title=?, content=?, published=? WHERE id=?');
        $u->execute([$title, $content, $published, $id]);
        $message = '<div class="alert alert-success">Annonce mise à jour.</div>';
        $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id = ?');
        $stmt->execute([$id]);
        $ann = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<div class="container mt-4">
    <h3>Modifier l'annonce</h3>
    <?php echo $message; ?>

    <form method="POST" class="card p-3 mt-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control mb-2" required value="<?php echo htmlspecialchars($ann['title']); ?>">

        <label>Contenu</label>
        <textarea name="content" class="form-control mb-2" rows="6"><?php echo htmlspecialchars($ann['content']); ?></textarea>

        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="published" name="published" <?php echo ($ann['published'])? 'checked':''; ?>>
            <label class="form-check-label" for="published">Publié</label>
        </div>

        <div class="d-grid">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>

    <a href="index.php" class="btn btn-link mt-3">← Retour aux annonces</a>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
