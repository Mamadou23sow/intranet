<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Liste des utilisateurs";
include __DIR__ . '/../../includes/header.php';

// Récupérer tous les utilisateurs
$sql = $pdo->query("SELECT u.*, d.nom AS department
  FROM users u
  LEFT JOIN departments d ON u.department_id = d.id
  ORDER BY u.nom");
$users = $sql->fetchAll(PDO::FETCH_ASSOC) ;
?>



<h3>Liste des utilisateurs</h3>
<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">Modifications enregistrées avec succès.</div>
<?php endif; ?>
<div class="d-flex justify-content-end mb-3">
    <a href="add_user.php" class="btn btn-success">➕ Ajouter un utilisateur</a>
</div>
<table class="table table-bordered table-striped mt-3">
    <tr class="table-success">
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Département</th>
        <th>Actions</th>

    </tr>

    <?php foreach($users as $u): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['nom']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><?php echo $u['role']; ?></td>
            <td><?= htmlspecialchars($u['department'] ?: '—'); ?></td>

            <td>
                <a class="btn btn-warning btn-sm"
                   href="edit_user.php?id=<?php echo $u['id']; ?>">Modifier</a>

                <a class="btn btn-danger btn-sm"
                   href="delete_user.php?id=<?php echo $u['id']; ?>"
                   onclick="return confirm('Supprimer cet utilisateur ?');">
                    Supprimer
                </a>
            </td>

        </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
