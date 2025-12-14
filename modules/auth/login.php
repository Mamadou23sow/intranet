

<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

// Si déjà connecté, rediriger vers le tableau de bord
if (!empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $sql = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $sql->execute([$email]);
    $user = $sql->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Connexion réussie
        $_SESSION['user'] = $user;
        if ($user['role'] === 'admin') {
            header("Location: ../../modules/admin/admin_home.php");
        } else {
          header("Location: ../../modules/user/user_home.php");
        }
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}

$page_title = 'Connexion';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:70vh;">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <img src="<?php echo $baseUrl; ?>/assets/img/a4.png" alt="Logo" class="rounded-circle" style="width:56px;height:56px;object-fit:cover;" />
                        <h4 class="mt-2">Connexion</h4>
                        <p class="text-muted">Accédez à votre espace Intranet</p>
                    </div>

                    <?php if (!empty($_GET['logged_out'])): ?>
                        <div class="alert alert-success">Vous avez été déconnecté.</div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary">Se connecter</button>
                        </div>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Besoin d'aide ? Contactez l'administrateur.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

