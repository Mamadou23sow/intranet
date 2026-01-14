<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = "Contactez-nous";

$message = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom     = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sujet   = isset($_POST['sujet']) ? trim($_POST['sujet']) : '';
    $contenu = isset($_POST['message']) ? trim($_POST['message']) : '';

    if ($nom === '') {
        $errors[] = "Le nom est requis.";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }

    if ($contenu === '') {
        $errors[] = "Le message est requis.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (nom, email, sujet, message, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $nom,
            $email,
            $sujet,
            $contenu
        ]);

        $message = "Votre message a été envoyé avec succès.";
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
    <h3>📧 Contactez-nous</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" class="card p-4 mt-3">

        <label>Nom</label>
        <input type="text" name="nom" class="form-control mb-2" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" required>

        <label>Sujet</label>
        <input type="text" name="sujet" class="form-control mb-2">

        <label>Message</label>
        <textarea name="message" class="form-control mb-3" rows="5" required></textarea>

        <button class="btn btn-success">Envoyer</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
