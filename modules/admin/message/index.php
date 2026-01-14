<?php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_admin();

$stmt = $pdo->query("
    SELECT * FROM contact_messages
    ORDER BY created_at DESC
");

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Messages de contact";
include __DIR__ . '/../../../includes/header.php';
?>

<h3>📩 Messages reçus</h3>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr class="<?php echo ($msg['is_read'] == 0) ? 'table-warning' : ''; ?>">
                <td><?php echo htmlspecialchars($msg['nom']); ?></td>
                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                <td><?php echo $msg['created_at']; ?></td>
                <td>
                    <?php echo $msg['is_read'] ? 'Lu' : 'Non lu'; ?>
                </td>
                <td>
                    <a href="view.php?id=<?php echo $msg['id']; ?>"
                       class="btn btn-sm btn-primary">
                       👁 Voir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
