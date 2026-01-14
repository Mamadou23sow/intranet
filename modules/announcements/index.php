<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = 'Annonces';
include __DIR__ . '/../../includes/header.php';

$userRole = $_SESSION['user']['role'];
$userDepartment = $_SESSION['user']['department_id'];

/* ===== ADMIN : voit tout ===== */
if ($userRole === 'admin') {

    $stmt = $pdo->query("
        SELECT a.*, d.nom AS department_name
        FROM announcements a
        LEFT JOIN departments d ON d.id = a.department_id
        ORDER BY a.created_at DESC
    ");
}
/* ===== USER : son département + tous ===== */
else {

    $stmt = $pdo->prepare("
        SELECT a.*, d.nom AS department_name
        FROM announcements a
        LEFT JOIN departments d ON d.id = a.department_id
        WHERE a.published = 1
        AND (a.department_id = 0 OR a.department_id = ?)
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$userDepartment]);
}

$annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>📢 Annonces</h3>

        <?php if ($userRole === 'admin'): ?>
            <a href="add_announcement.php" class="btn btn-success">
                ➕ Nouvelle annonce
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($annonces)): ?>
        <div class="alert alert-info">Aucune annonce disponible.</div>
    <?php endif; ?>

    <?php foreach ($annonces as $a): ?>
        <div class="card mb-3">
            <div class="card-body">

                <h5><?php echo htmlspecialchars($a['title']); ?></h5>

                <small class="text-muted">
                    Département :
                    <?php
                        echo ($a['department_id'] == 0)
                            ? 'Tous'
                            : htmlspecialchars($a['department_name']);
                    ?>
                    — <?php echo date('d/m/Y H:i', strtotime($a['created_at'])); ?>
                </small>

                <div class="mt-2">
                    <?php echo nl2br(htmlspecialchars($a['content'])); ?>
                </div>

                <?php if ($userRole === 'admin'): ?>
                    <div class="mt-3">
                        <a href="edit_announcement.php?id=<?php echo $a['id']; ?>"
                           class="btn btn-warning btn-sm">✏ Modifier</a>

                        <a href="delete_announcement.php?id=<?php echo $a['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer cette annonce ?');">
                           🗑 Supprimer
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>

</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
