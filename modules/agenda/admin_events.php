<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Gestion Agenda";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->query("
    SELECT a.*, u.nom 
    FROM agenda a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.date_event ASC
");

$data = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h3 style="color:#0F7D18;">📋 Gestion de l'agenda</h3>

<table class="table table-striped mt-3">
    <thead class="table-success">
        <tr>
            <th>Utilisateur</th>
            <th>Titre</th>
            <th>Date</th>
            <th>Heure</th>
            <th>Type</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data as $ev): ?>
        <tr>
            <td><?= $ev['nom'] ?></td>
            <td><?= $ev['titre'] ?></td>
            <td><?= $ev['date_event'] ?></td>
            <td><?= $ev['heure_event'] ?></td>
            <td><?= $ev['type_event'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
