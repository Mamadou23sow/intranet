<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$page_title = "FAQ - Questions fréquentes";
include __DIR__ . '/../includes/header.php';

/* Récupérer FAQ visibles */
$faqs = $pdo->query("
    SELECT question, answer 
    FROM faq_questions
    WHERE is_visible = 1
    ORDER BY created_at DESC
")->fetchAll();

/* Envoi d'une question */
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question']);

    if ($question !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO faq_questions (question, user_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$question, $_SESSION['user']['id']]);
        $message = "Votre question a été envoyée. Elle sera publiée après validation.";
    }
}
?>

<div class="container mt-4">
    <h3>❓ Foire Aux Questions</h3>

    <hr>

    <?php foreach ($faqs as $f): ?>
        <div class="card mb-3">
            <div class="card-body">
                <strong>❓ <?= htmlspecialchars($f['question']) ?></strong>
                <p class="mt-2">✅ <?= nl2br(htmlspecialchars($f['answer'])) ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <hr>

    <h5>✍️ Poser une question</h5>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <textarea name="question" class="form-control mb-2" required
                  placeholder="Écrivez votre question ici..."></textarea>
        <button class="btn btn-success">Envoyer</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
