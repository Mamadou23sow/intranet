<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = 'Annonces';
include __DIR__ . '/../../includes/header.php';

$stmt = $pdo->prepare('SELECT a.*, u.nom AS author_name FROM announcements a LEFT JOIN users u ON a.user_id = u.id WHERE a.published = 1 ORDER BY a.created_at DESC');
$stmt->execute();
$annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Annonces</h3>
            <p class="text-muted">Actualités et communications internes.</p>
        </div>
        <div>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <a href="add_announcement.php" class="btn btn-success">+ Nouvelle annonce</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($annonces)): ?>
        <div class="alert alert-info">Aucune annonce pour l'instant.</div>
    <?php else: ?>
        <?php foreach ($annonces as $a): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($a['title']); ?></h5>
                    <p class="text-muted small mb-2">Par <?php echo isset($a['author_name']) ? htmlspecialchars($a['author_name']) : ''; ?> — <?php echo date('d/m/Y H:i', strtotime($a['created_at'])); ?></p>
                    <div><?php echo nl2br(htmlspecialchars($a['content'])); ?></div>
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                        <div class="mt-3">
                            <a href="edit_announcement.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-secondary">Modifier</a>
                            <a href="delete_announcement.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette annonce ?');">Supprimer</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
