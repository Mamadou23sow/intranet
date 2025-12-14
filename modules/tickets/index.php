<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Tickets IT";
include __DIR__ . '/../../includes/header.php';

$is_admin = ($_SESSION['user']['role'] === 'admin');
$user_id = $_SESSION['user']['id'];

/* --- STATS UTILISATEUR --- */
$sql_user = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id=?");
$sql_user->execute([$user_id]);
$user_total = $sql_user->fetchColumn();

$sql_user_open = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id=? AND statut='ouvert'");
$sql_user_open->execute([$user_id]);
$user_ouvert = $sql_user_open->fetchColumn();

/* --- STATS ADMIN --- */
$total_all = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();
$all_open   = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='ouvert'")->fetchColumn();
$all_encours= $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='en cours'")->fetchColumn();
$all_resolu = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut='résolu'")->fetchColumn();

?>

<style>
    .card-ticket {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        transition: .2s;
        text-align: center;
    }
    .card-ticket:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .card-ticket h5 {
        color: #0F7D18;
        font-weight: bold;
    }
    .stat-number {
        font-size: 26px;
        font-weight: bold;
    }
</style>

<h2 class="mb-4" style="color:#0F7D18;">🎫 Module Tickets IT</h2>


<!-- ===================== SI UTILISATEUR ===================== -->
<?php if (!$is_admin): ?>

<div class="row">

    <div class="col-md-6">
        <div class="card-ticket">
            <h5>➕ Créer un Ticket</h5>
            <p>Soumettre une demande IT</p>
            <a href="new_ticket.php" class="btn btn-success">Créer un ticket</a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-ticket">
            <h5>📄 Mes Tickets</h5>
            <p class="stat-number"><?= $user_total ?></p>
            <p><?= $user_ouvert ?> ouvert(s)</p>
            <a href="my_ticket.php" class="btn btn-outline-success">Voir mes tickets</a>
        </div>
    </div>

</div>

<?php endif; ?>


<!-- ===================== SI ADMIN ===================== -->
<?php if ($is_admin): ?>

<h3 class="mt-4" style="color:#0F7D18;">Espace Administrateur</h3>

<div class="row mt-3">

    <div class="col-md-4">
        <div class="card-ticket">
            <h5>📋 Tous les tickets</h5>
            <p class="stat-number"><?= $total_all ?></p>
            <a href="admin_ticket.php" class="btn btn-danger">Gérer les tickets</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-ticket">
            <h5>🟢 Ouverts</h5>
            <p class="stat-number"><?= $all_open ?></p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-ticket">
            <h5>🟡 En cours</h5>
            <p class="stat-number"><?= $all_encours ?></p>
        </div>
    </div>

</div>

<div class="row mt-3">

    <div class="col-md-4">
        <div class="card-ticket">
            <h5>🔵 Résolus</h5>
            <p class="stat-number"><?= $all_resolu ?></p>
        </div>
    </div>

</div>

<?php endif; ?>


<?php include __DIR__ . '/../../includes/footer.php'; ?>
