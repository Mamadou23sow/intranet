<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old     = isset($_POST['old_password']) ? $_POST['old_password'] : '';
    $new     = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if ($new !== $confirm) {
        $message = "Les mots de passe ne correspondent pas.";
    } else {

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($old, $hash)) {
            $message = "Ancien mot de passe incorrect.";
        } else {

            $newHash = password_hash($new, PASSWORD_DEFAULT);

            $u = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $u->execute([$newHash, $_SESSION['user']['id']]);

            $message = "Mot de passe mis à jour avec succès.";
        }
    }
}

$page_title = "Changer le mot de passe";
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>🔒 Changer le mot de passe</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="card p-3 mt-3">
        <input type="password" name="old_password" class="form-control mb-2"
               placeholder="Ancien mot de passe" required>

        <input type="password" name="new_password" class="form-control mb-2"
               placeholder="Nouveau mot de passe" required>

        <input type="password" name="confirm_password" class="form-control mb-2"
               placeholder="Confirmer le mot de passe" required>

        <button class="btn btn-success">Enregistrer</button>
    </form>

    <a href="index.php" class="btn btn-link mt-3">← Retour au profil</a>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
