<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Supprimer un utilisateur";
include __DIR__ . '/../../includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<div class='alert alert-danger'>ID invalide.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Récupération des infos utilisateur
$sql = $pdo->prepare("SELECT * FROM users WHERE id=?");
$sql->execute([$id]);
$user = $sql->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<div class='alert alert-danger'>Utilisateur introuvable.</div>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<h3>Confirmer la suppression</h3>

<div class="card p-4 mt-3">
    <p><strong>ID :</strong> <?php echo $user['id']; ?></p>
    <p><strong>Nom :</strong> <?php echo $user['nom']; ?></p>
    <p><strong>Email :</strong> <?php echo $user['email']; ?></p>
    <p><strong>Rôle :</strong> <?php echo $user['role']; ?></p>

    <div class="alert alert-danger mt-3">
        Voulez-vous vraiment supprimer cet utilisateur ?
    </div>

    <form method="POST" action="delete_user_action.php">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

        <button class="btn btn-danger">Oui, supprimer</button>
        <a href="list_users.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
