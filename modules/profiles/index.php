<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Mon profil";
include __DIR__ . '/../../includes/header.php';

// Récupérer l'utilisateur + département
$stmt = $pdo->prepare("
    SELECT u.*, d.nom AS department
    FROM users u
    LEFT JOIN departments d ON u.department_id = d.id
    WHERE u.id = ?
");
$stmt->execute([$_SESSION['user']['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Chemin AVATAR (IMPORTANT : chemin web absolu)
$avatar = !empty($user['avatar'])
    ? "/intranet/uploads/avatars/" . $user['avatar']
    : "/intranet/assets/avatar-default.png";
?>

<div class="container mt-4">
    <h3>👤 Mon profil</h3>

    <div class="row mt-4">

        <!-- PHOTO -->
        <div class="col-md-4 text-center">
            <img src="<?= htmlspecialchars($avatar); ?>"
                 class="img-thumbnail mb-3"
                 style="width:180px;height:180px;object-fit:cover;border-radius:50%;">

            <form action="update_photo.php" method="post" enctype="multipart/form-data">
                <input type="file" name="avatar" class="form-control mb-2" required>
                <button class="btn btn-outline-success btn-sm">Changer la photo</button>
            </form>
        </div>

        <!-- INFOS -->
        <div class="col-md-8">
            <table class="table table-bordered">
                <tr>
                    <th>Nom</th>
                    <td><?= htmlspecialchars($user['nom']); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                </tr>
                <tr>
                    <th>Rôle</th>
                    <td><?= htmlspecialchars($user['role']); ?></td>
                </tr>
                <tr>
                    <th>Département</th>
                    <td><?= htmlspecialchars($user['department'] ?: 'Non affecté'); ?></td>
                </tr>
            </table>

            <a href="change_password.php" class="btn btn-warning btn-sm">
                🔒 Modifier le mot de passe
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
