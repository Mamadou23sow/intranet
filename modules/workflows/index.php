<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Workflows";
include __DIR__ . '/../../includes/header.php';

$is_admin = ($_SESSION['user']['role'] === 'admin');
$user_id = $_SESSION['user']['id'];

/* ---- STATS USER ---- */
$sql_user = $pdo->prepare("SELECT COUNT(*) FROM workflows WHERE user_id=?");
$sql_user->execute([$user_id]);
$user_total = $sql_user->fetchColumn();

/* ---- STATS ADMIN ---- */
$total_all = $pdo->query("SELECT COUNT(*) FROM workflows")->fetchColumn();
$all_soumis = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='soumis'")->fetchColumn();
$all_cours = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='en cours'")->fetchColumn();
$all_valide = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='validé'")->fetchColumn();
$all_rejete = $pdo->query("SELECT COUNT(*) FROM workflows WHERE statut='rejeté'")->fetchColumn();
?>

<style>
.card-wf {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: .2s;
    text-align: center;
}
.card-wf:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}
.card-wf h5 {
    color: #0F7D18;
}
.stat {
    font-size: 24px;
    font-weight: bold;
}
</style>

<h2 style="color:#0F7D18;" class="mb-4">🔄 Workflows</h2>


<!-- ===================== UTILISATEUR ===================== -->
<?php if (!$is_admin): ?>
<div class="row">

    <div class="col-md-6">
        <div class="card-wf">
            <h5>➕ Nouvelle demande</h5>
            <p>Soumettre un workflow</p>
            <a href="new_workflow.php" class="btn btn-success">Créer</a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-wf">
            <h5>📄 Mes demandes</h5>
            <p class="stat"><?= $user_total ?></p>
            <a href="my_workflows.php" class="btn btn-outline-success">Voir mes workflows</a>
        </div>
    </div>

</div>
<?php endif; ?>


<!-- ===================== ADMIN ===================== -->
<?php if ($is_admin): ?>

<h3 class="mt-4" style="color:#0F7D18;">Espace Administrateur</h3>

<div class="row mt-3">

    <div class="col-md-3">
        <div class="card-wf">
            <h5>📋 Total</h5>
            <p class="stat"><?= $total_all ?></p>
            <a href="admin_workflows.php" class="btn btn-danger">Gérer</a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-wf">
            <h5>🟢 Soumis</h5>
            <p class="stat"><?= $all_soumis ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-wf">
            <h5>🟡 En cours</h5>
            <p class="stat"><?= $all_cours ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-wf">
            <h5>🔵 Validés</h5>
            <p class="stat"><?= $all_valide ?></p>
        </div>
    </div>

</div>

<div class="row mt-3">

    <div class="col-md-3">
        <div class="card-wf">
            <h5>🔴 Rejetés</h5>
            <p class="stat"><?= $all_rejete ?></p>
        </div>
    </div>

</div>

<?php endif; ?>


<?php include __DIR__ . '/../../includes/footer.php'; ?>
