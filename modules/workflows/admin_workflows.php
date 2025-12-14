<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();
$page_title = "Gestion Workflows";
include __DIR__ . '/../../includes/header.php';

// filtering by status
$allowedFilters = ['all', 'soumis', 'en cours', 'validé', 'rejeté'];
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
if (!in_array($filter, $allowedFilters)) $filter = 'all';

if ($filter === 'all') {
    $stmt = $pdo->prepare("SELECT w.*, u.nom, u.email FROM workflows w JOIN users u ON w.user_id = u.id ORDER BY w.date_creation DESC");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT w.*, u.nom, u.email FROM workflows w JOIN users u ON w.user_id = u.id WHERE w.statut = ? ORDER BY w.date_creation DESC");
    $stmt->execute([$filter]);
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
// Title for the filter
$filterNames = [
    'all' => 'Tous',
    'soumis' => 'Soumis',
    'en cours' => 'En cours',
    'validé' => 'Validés',
    'rejeté' => 'Rejetés',
];
$filterLabel = isset($filterNames[$filter]) ? $filterNames[$filter] : 'Tous';
?>

<div class="d-flex align-items-center justify-content-between">
    <h3 style="color:#0F7D18;">📋 Gestion Workflows — <?php echo htmlspecialchars($filterLabel); ?></h3>
    <div>
        <a href="admin_workflows.php?filter=all" class="btn btn-sm <?php echo ($filter==='all')? 'btn-primary':'btn-outline-primary'; ?>">Tous</a>
        <a href="admin_workflows.php?filter=soumis" class="btn btn-sm <?php echo ($filter==='soumis')? 'btn-primary':'btn-outline-primary'; ?>">Soumis</a>
        <a href="admin_workflows.php?filter=en%20cours" class="btn btn-sm <?php echo ($filter==='en cours')? 'btn-primary':'btn-outline-primary'; ?>">En cours</a>
        <a href="admin_workflows.php?filter=valid%C3%A9" class="btn btn-sm <?php echo ($filter==='validé')? 'btn-primary':'btn-outline-primary'; ?>">Validés</a>
        <a href="admin_workflows.php?filter=rejet%C3%A9" class="btn btn-sm <?php echo ($filter==='rejeté')? 'btn-primary':'btn-outline-primary'; ?>">Rejetés</a>
    </div>
</div>

<table class="table table-striped mt-3">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Utilisateur</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Voir</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($data as $w): ?>
        <tr>
            <td><?= $w['id'] ?></td>
            <td><?= $w['nom'] ?> (<?= $w['email'] ?>)</td>
            <td><?= $w['type'] ?></td>
            <td><?= $w['statut'] ?></td>
            <td><?= $w['date_creation'] ?></td>
            <td>
                <a href="view_workflows.php?id=<?= $w['id'] ?>" class="btn btn-primary btn-sm">Ouvrir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
