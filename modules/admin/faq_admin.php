<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Gestion FAQ";
include __DIR__ . '/../../includes/header.php';

/* Réponse admin */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE faq_questions
        SET answer = ?, is_visible = 1
        WHERE id = ?
    ");
    $stmt->execute([$_POST['answer'], $_POST['id']]);
}

/* Questions non répondues */
$questions = $pdo->query("
    SELECT * FROM faq_questions
    WHERE answer IS NULL
    ORDER BY created_at ASC
")->fetchAll();
?>

<div class="container mt-4">
    <h3>🛠️ Gestion FAQ</h3>

    <?php foreach ($questions as $q): ?>
        <div class="card mb-3">
            <div class="card-body">
                <strong>❓ <?= htmlspecialchars($q['question']) ?></strong>

                <form method="post" class="mt-2">
                    <input type="hidden" name="id" value="<?= $q['id'] ?>">
                    <textarea name="answer" class="form-control mb-2" required
                              placeholder="Réponse de l'administrateur"></textarea>
                    <button class="btn btn-primary btn-sm">Publier la réponse</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($questions)): ?>
        <div class="alert alert-success">Aucune question en attente.</div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
