<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$user_id = $_SESSION['user']['id'];
$page_title = "Mes workflows";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->prepare("SELECT * FROM workflows WHERE user_id=? ORDER BY date_creation DESC");
$sql->execute([$user_id]);
$data = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h3 style="color:#0F7D18;">📄 Mes workflows</h3>

<table class="table table-bordered mt-3">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Détails</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data as $w): ?>
        <tr>
            <td><?= $w['id'] ?></td>
            <td><?= $w['type'] ?></td>
            <td><?= $w['statut'] ?></td>
            <td><?= $w['date_creation'] ?></td>
            <td>
                <a href="view_workflows.php?id=<?= $w['id'] ?>" class="btn btn-sm btn-primary">Voir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
