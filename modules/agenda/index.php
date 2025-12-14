<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Agenda";
include __DIR__ . '/../../includes/header.php';

// Vérifier rôle
$is_admin = ($_SESSION['user']['role'] === 'admin');

// Filtre (compatible PHP 5.5)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'avenir';

// Requêtes suivant les filtres
if ($filter === "week") {
    $query = "
        SELECT * FROM agenda
        WHERE YEARWEEK(date_event, 1) = YEARWEEK(CURDATE(), 1)
        ORDER BY date_event ASC";
} elseif ($filter === "all") {
    $query = "SELECT * FROM agenda ORDER BY date_event ASC";
} else { 
    // 'avenir'
    $query = "
        SELECT * FROM agenda
        WHERE date_event >= CURDATE()
        ORDER BY date_event ASC";
}

$data = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="font-weight:bold;">📅 Agenda</h2>
<p>Consultez les activités, réunions et événements programmés.</p>

<!-- BOUTON ADMIN : CRÉER ÉVÉNEMENT -->
<?php if ($is_admin): ?>
    <a href="admin_new_event.php" class="btn btn-success mb-3">➕ Créer un événement</a>
<?php endif; ?>

<!-- FILTRES -->
<div class="mb-3">
    <a href="?filter=avenir" class="btn btn-primary <?php if($filter=='avenir') echo 'active'; ?>">À venir</a>
    <a href="?filter=week" class="btn btn-outline-primary <?php if($filter=='week') echo 'active'; ?>">Cette semaine</a>
    <a href="?filter=all" class="btn btn-outline-primary <?php if($filter=='all') echo 'active'; ?>">Tous</a>
</div>

<?php if (empty($data)): ?>

    <div class="alert alert-info">Aucun événement trouvé pour la sélection.</div>

<?php else: ?>

    <?php foreach ($data as $event): ?>
    <div class="card p-3 mb-3 shadow-sm">

        <h5 class="text-success"><?= htmlspecialchars($event['titre']); ?></h5>
        <p><?= htmlspecialchars($event['description']); ?></p>

        <div class="text-muted">
            📅 <?= $event['date_event']; ?> — 🕒 <?= $event['heure_event']; ?><br>
            🏷 Catégorie : <?= $event['type_event']; ?>
        </div>

        <!-- BOUTON POUR TOUS LES UTILISATEURS -->
        <div class="mt-3">
            <a href="view_event.php?id=<?= $event['id']; ?>" 
               class="btn btn-primary btn-sm w-10">
               👁 Voir
            </a>
        </div>

        <!-- BOUTONS ADMIN -->
        <?php if ($is_admin): ?>
            <div class="mt-2 d-flex gap-2">
                <a href="edit_event.php?id=<?= $event['id']; ?>" 
                   class="btn btn-warning btn-sm w-10">✏ Modifier</a>

                <a href="delete_event.php?id=<?= $event['id']; ?>" 
                   class="btn btn-danger btn-sm 10"
                   onclick="return confirm('Supprimer cet événement ?');">
                   🗑 Supprimer
                </a>
            </div>
        <?php endif; ?>

    </div>
<?php endforeach; ?>

<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
