<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
//require_user(); // bloque si pas connecté ou si admin-only (géré dans auth)

$page_title = "Tableau de bord utilisateur";
include __DIR__ . '/../../includes/header.php';

$user = $_SESSION['user'];
?>

<?php
// 📄 Documents ajoutés cette semaine
$docsStmt = $pdo->query("
    SELECT COUNT(*) 
    FROM documents 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
");
$nbDocs = $docsStmt->fetchColumn();

// 🎫 Tickets en attente
$ticketsStmt = $pdo->query("
    SELECT COUNT(*) 
    FROM tickets 
    WHERE statut = 'en attente'
");
$nbTickets = $ticketsStmt->fetchColumn();

// 📢 Annonces publiées aujourd'hui
$annStmt = $pdo->query("
    SELECT COUNT(*) 
    FROM announcements 
    WHERE published = 1
      AND DATE(created_at) = CURDATE()
");
$nbAnnonces = $annStmt->fetchColumn();
?>

<h2 class="mb-3"> Bienvenue, <?php echo htmlspecialchars($user['nom']); ?></h2>
<p class="text-muted mb-4">Voici votre espace personnel Intranet.</p>

<!-- ACCÈS RAPIDES -->
<h4 class="mb-3">Accès rapides</h4>

<div class="row g-4">

    <div class="col-md-4">
        <a href="../../modules/documents/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📁</div>
                <h5 class="mt-3">Documents</h5>
                <p class="text-muted">Accéder aux fichiers internes</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="../../modules/agenda/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🗓️</div>
                <h5 class="mt-3">Agenda</h5>
                <p class="text-muted">Vos activités et réunions</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="../../modules/tickets/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🎫</div>
                <h5 class="mt-3">Tickets IT</h5>
                <p class="text-muted">Support & assistance technique</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="../../modules/announcements/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📢</div>
                <h5 class="mt-3">Annonces</h5>
                <p class="text-muted">Actualités de l’institution</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="../../modules/workflows/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🔄</div>
                <h5 class="mt-3">Workflows</h5>
                <p class="text-muted">Demandes et validations</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="../../modules/contacts/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📞</div>
                <h5 class="mt-3">Contacts internes</h5>
                <p class="text-muted">Services & collègues</p>
            </div>
        </a>
    </div>

</div>

<!-- SECTION INFORMATIONS RÉCENTES -->
<h4 class="mt-5">📌 Informations récentes</h4>

<div class="card p-3 shadow-sm">
    <ul class="mb-0">
        <li>
            <?= $nbDocs ?> nouveau<?= $nbDocs > 1 ? 'x' : '' ?> document<?= $nbDocs > 1 ? 's' : '' ?>
            ajouté<?= $nbDocs > 1 ? 's' : '' ?> cette semaine
        </li>

        <li>
            <?= $nbTickets ?> ticket<?= $nbTickets > 1 ? 's' : '' ?> IT en attente de traitement
        </li>

        <li>
            <?= $nbAnnonces ?> annonce<?= $nbAnnonces > 1 ? 's' : '' ?> publiée<?= $nbAnnonces > 1 ? 's' : '' ?> aujourd'hui
        </li>
    </ul>
</div>


<?php include __DIR__ . '/../../includes/footer.php'; ?>
