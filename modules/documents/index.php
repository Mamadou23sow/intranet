<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Documents internes";
include __DIR__ . '/../../includes/header.php';

// Récupération des documents
$sql = $pdo->query("SELECT * FROM documents ORDER BY created_at DESC");
$docs = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-3">📁 Documents internes</h2>

<?php if (isset($_GET['uploaded'])): ?>
    <div class="alert alert-success">Document ajouté avec succès.</div>
<?php endif; ?>
<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Document modifié avec succès.</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Document supprimé avec succès.</div>
<?php endif; ?>

<div class="card p-3 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <input type="text" class="form-control w-50" placeholder="Rechercher...">

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="charger.php" class="btn btn-success">➕ Ajouter un document</a>
        <?php endif; ?>

    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Taille</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($docs as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['titre']); ?></td>
                <td><?= htmlspecialchars($d['categorie']); ?></td>
                <td><?= number_format($d['taille']/1024, 1); ?> Ko</td>
                <td><?= $d['created_at']; ?></td>
                <td>
                    <a href="download.php?id=<?= $d['id']; ?>" class="btn btn-secondary btn-sm">⬇ Télécharger</a>
                    <a href="view.php?id=<?= $d['id']; ?>" class="btn btn-outline-primary btn-sm">Voir</a>

                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="delete.php?id=<?= $d['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer ce document ?');">🗑️</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
