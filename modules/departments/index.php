<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Départements";
include __DIR__ . '/../../includes/header.php';

$deps = $pdo->query("SELECT * FROM departments ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>🏢 Départements</h3>
        <a href="add.php" class="btn btn-success">➕ Ajouter</a>
    </div>

    <?php if (empty($deps)): ?>
        <div class="alert alert-info">Aucun département créé.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($deps as $d): ?>
                <tr>
                    <td><?php echo htmlspecialchars($d['nom']); ?></td>
                    <td><?php echo htmlspecialchars($d['description']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-warning">✏</a>
                        <a href="delete.php?id=<?php echo $d['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer ce département ?');">🗑</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
