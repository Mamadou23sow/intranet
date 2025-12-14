<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Tous les Tickets";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->query("SELECT tickets.*, users.nom 
                    FROM tickets
                    JOIN users ON users.id = tickets.user_id
                    ORDER BY date_creation DESC");
$tickets = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Tous les Tickets</h2>

<table class="table table-striped mt-3">
<tr class="table-dark">
<th>ID</th><th>Titre</th><th>Utilisateur</th><th>Statut</th><th>Priorité</th><th>Date</th><th>Voir</th>
</tr>

<?php foreach($tickets as $t): ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= htmlspecialchars($t['titre']) ?></td>
<td><?= $t['nom'] ?></td>
<td><?= $t['statut'] ?></td>
<td><?= $t['priorite'] ?></td>
<td><?= $t['date_creation'] ?></td>
<td><a href="view_ticket.php?id=<?= $t['id'] ?>" class="btn btn-primary btn-sm">Ouvrir</a></td>
</tr>
<?php endforeach; ?>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
