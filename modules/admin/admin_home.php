<?php
require_once __DIR__ . '/../../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$page_title = "Dashboard Administrateur";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';


/* --- STATISTIQUES --- */

// Utilisateurs
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Tickets
$total_tickets      = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();
$tickets_ouverts    = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='ouvert'")->fetchColumn();
$tickets_en_cours   = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='en cours'")->fetchColumn();
$tickets_resolus    = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='résolu'")->fetchColumn();
$tickets_fermes     = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='fermé'")->fetchColumn();

// Workflows
$total_workflows    = $pdo->query("SELECT COUNT(*) FROM workflows")->fetchColumn();
$wf_soumis          = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='soumis'")->fetchColumn();
$wf_en_cours       = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='en cours'")->fetchColumn();
$wf_valides        = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='validé'")->fetchColumn();
$wf_rejetes        = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='rejeté'")->fetchColumn();    
// Comptes pour autres modules — définir proprement et éviter les notices si les tables manquent
try {
    $total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
} catch (Exception $e) {
    $total_events = 0;
}

try {
    $total_docs = $pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();
} catch (Exception $e) {
    $total_docs = 0;
}



try {
    $total_announcements = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
} catch (Exception $e) {
    $total_announcements = 0;
}
?>

<style>
.dashboard-title {
    font-size: 28px;
    font-weight: bold;
    color: #0F7D18;
}

.card-dashboard {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: .2s;
    text-align: center;
}

.card-dashboard:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.card-dashboard h5 {
    color: #0F7D18;
    font-weight: bold;
}

.stat-number {
    font-size: 26px;
    font-weight: bold;
    color: #333;
}
</style>

<h2 class="dashboard-title">Tableau de bord Administrateur</h2>

<!-- ======================= ROW 1 : MODULES PRINCIPAUX ======================= -->

<div class="row mt-4">

    <!-- Utilisateurs -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>👥 Utilisateurs</h5>
            <p class="stat-number"><?= $total_users ?></p>
            <a href="../admin/list_user.php" class="btn btn-outline-success btn-sm">Gérer les utilisateurs</a>
        </div>
    </div>

    <!-- Tickets -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🎫 Tickets IT</h5>
            <p class="stat-number"><?= $total_tickets ?></p>
            <a href="../tickets/admin_ticket.php" class="btn btn-outline-danger btn-sm">Voir tous les tickets</a>
        </div>
    </div>

    <!-- Documents -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>📁 Documents</h5>
            <p class="stat-number"><?= $total_docs ?></p>
            <a href="../documents/index.php" class="btn btn-outline-primary btn-sm ">Gére les documents</a>
        </div>
    </div>

    <!-- Version -->


</div>

<!-- ======================= ROW 3 : AUTRES MODULES ======================= -->

<h3 class="mt-5" style="color:#0F7D18;">Autres Modules</h3>

<div class="row mt-3">

    <!-- Agenda -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🗓️ Agenda</h5>
            <p class="stat-number"><?= $total_events ?></p>
            <a href="../agenda/index.php" class="btn btn-outline-success btn-sm">Gérer les événements</a>
        </div>
    </div>

    <!-- Workflow interne -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🔄 Workflows</h5>
            <p class="stat-number"><?= $total_workflows ?></p>
            <a href="../workflows/admin_workflows.php" class="btn btn-outline-success btn-sm">Gérer les workflows</a>
        </div>
    </div>

    <!-- Annonces internes -->
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>📢 Annonces</h5>
            <p class="stat-number"><?= $total_announcements ?></p>
            <a href="../announcements/index.php" class="btn btn-outline-success btn-sm">Gérer les annonces</a>
        </div>
    </div>

</div>

<!-- ======================= ROW 2 : TICKETS DETAILS ======================= -->

<h3 class="mt-5" style="color:#0F7D18;">État des Tickets</h3>

<div class="row mt-3">

    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🟢 Ouverts</h5>
            <p class="stat-number"><?= $tickets_ouverts ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🟡 En cours</h5>
            <p class="stat-number"><?= $tickets_en_cours ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>🔵 Résolus</h5>
            <p class="stat-number"><?= $tickets_resolus ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>⚫ Fermés</h5>
            <p class="stat-number"><?= $tickets_fermes ?></p>
        </div>
    </div>

</div>



<!-- ======================= ROW 4 : WORKFLOWS DETAILS ======================= -->
<h3 class="mt-5" style="color:#0F7D18;">État des Workflows</h3>
<div class="row mt-3">
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>📥 Soumis</h5>
            <p class="stat-number"><?= $wf_soumis ?></p>
            <a href="../workflows/admin_workflows.php?filter=soumis" class="btn btn-sm btn-outline-secondary mt-2">Voir</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>⚙️ En cours</h5>
            <p class="stat-number"><?= $wf_en_cours ?></p>
            <a href="../workflows/admin_workflows.php?filter=en%20cours" class="btn btn-sm btn-outline-secondary mt-2">Voir</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>✅ Validés</h5>
            <p class="stat-number"><?= $wf_valides ?></p>
            <a href="../workflows/admin_workflows.php?filter=validé" class="btn btn-sm btn-outline-secondary mt-2">Voir</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard">
            <h5>❌ Rejetés</h5>
            <p class="stat-number"><?= $wf_rejetes ?></p>
            <a href="../workflows/admin_workflows.php?filter=rejeté" class="btn btn-sm btn-outline-secondary mt-2">Voir</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
