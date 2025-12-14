

<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: modules/auth/login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<?php
$page_title = "Titre de la page";
include __DIR__ . '../includes/header.php'; // adapte le chemin selon l'emplacement du fichier
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Bienvenue, <?php echo $user['nom']; ?> </h3>
    <p>Voici votre tableau de bord intranet.</p>

    <div class="row g-4">

    <div class="col-md-4">
        <a href="modules/documents/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📁</div>
                <h5 class="mt-3">Documents</h5>
                <p class="text-muted">Accéder aux fichiers internes</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="modules/agenda/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🗓️</div>
                <h5 class="mt-3">Agenda</h5>
                <p class="text-muted">Vos activités et réunions</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="modules/tickets/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🎫</div>
                <h5 class="mt-3">Tickets IT</h5>
                <p class="text-muted">Support & assistance technique</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="modules/announcements/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📢</div>
                <h5 class="mt-3">Annonces</h5>
                <p class="text-muted">Actualités de l’institution</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="modules/workflows/index.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">🔄</div>
                <h5 class="mt-3">Workflows</h5>
                <p class="text-muted">Demandes et validations</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="contact.php" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center">
                <div class="fs-1">📞</div>
                <h5 class="mt-3">Contacts internes</h5>
                <p class="text-muted">Services & collègues</p>
            </div>
        </a>
    </div>

</div>


    

</body>
</html>

<?php include __DIR__ . '../includes/footer.php'; ?>
