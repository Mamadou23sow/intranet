<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$user_id = $_SESSION['user']['id'];
$page_title = "Mes évènements";
include __DIR__ . '/../../includes/header.php';

$sql = $pdo->prepare("SELECT * FROM agenda WHERE user_id=? ORDER BY date_event ASC");
$sql->execute([$user_id]);
$data = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h3 style="color:#0F7D18;">📅 Mes évènements</h3>

<table class="table table-bordered mt-3">
    <thead class="table-success">
        <tr>
            <th>Titre</th>
            <th>Date</th>
            <th>Heure</th>
            <th>Type</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data as $ev): ?>
        <tr>
            <td><?= $ev['titre'] ?></td>
            <td><?= $ev['date_event'] ?></td>
            <td><?= $ev['heure_event'] ?></td>
            <td><?= $ev['type_event'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
