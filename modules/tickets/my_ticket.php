<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Mes Tickets";
include __DIR__ . '/../../includes/header.php';

$user_id = $_SESSION['user']['id'];
$sql = $pdo->prepare("SELECT * FROM tickets WHERE user_id=? ORDER BY date_creation DESC");
$sql->execute([$user_id]);
$tickets = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>🎟️ Mes Tickets</h2>

<table class="table table-bordered mt-3">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Statut</th>
            <th>Priorité</th>
            <th>Date</th>
            <th>Voir</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($tickets as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= htmlspecialchars($t['titre']) ?></td>
            <td><?= $t['statut'] ?></td>
            <td><?= $t['priorite'] ?></td>
            <td><?= $t['date_creation'] ?></td>
            <td>
                <a href="view_ticket.php?id=<?= $t['id'] ?>" class="btn btn-primary btn-sm">Ouvrir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
