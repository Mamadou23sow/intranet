<?php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id=?");
$stmt->execute([$id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    header('Location: index.php');
    exit;
}

$pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id=?")
    ->execute([$id]);

$page_title = "Message";
include __DIR__ . '/../../../includes/header.php';
?>

<h3>📨 Message de <?php echo htmlspecialchars($message['nom']); ?></h3>

<p><strong>Email :</strong> <?php echo htmlspecialchars($message['email']); ?></p>
<p><strong>Date :</strong> <?php echo $message['created_at']; ?></p>

<div class="card p-3 mt-3">
    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
</div>

<div class="mt-3">
    <a href="reply.php?id=<?php echo $message['id']; ?>" class="btn btn-success">
        ✉️ Répondre
    </a>
    <a href="index.php" class="btn btn-secondary">
        ⬅ Retour
    </a>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
