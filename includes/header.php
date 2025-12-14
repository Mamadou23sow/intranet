<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$baseUrl = "/intranet";

if (!isset($page_title)) {
    $page_title = "Intranet";
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/bootstrap.min.css">

    <style>
        body {
            padding-top: 80px;
            background:#f4f7fa;
        }

        /* ======= TOPBAR ======= */
        .topbar {
            background-color: #0F7D18;
            padding: 10px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }

        .menu-btn {
            font-size: 28px;
            cursor: pointer;
            color: white;
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-container img {
            height: 36px;
        }

        /* ======= MENU LATERAL GAUCHE (SLIDE-IN) ======= */
        .side-menu {
            position: fixed;
            top: 0;
            left: -260px;
            width: 260px;
            height: 100vh;
            background: white;
            box-shadow: 3px 0 10px rgba(0,0,0,0.2);
            padding-top: 90px;
            z-index: 1200;
            transition: 0.3s;
            overflow-y: auto;
        }

        .side-menu.open {
            left: 0;
        }

        .side-menu a {
            display: block;
            padding: 12px 20px;
            font-size: 16px;
            color: #333;
            text-decoration: none;
        }

        .side-menu a:hover {
            background: #0F7D18;
            color: white;
        }

        .menu-title {
            font-weight: bold;
            padding: 8px 20px;
            font-size: 14px;
            color: #0F7D18;
        }
    </style>

    <script>
        function toggleSideMenu() {
            const menu = document.getElementById("sideMenu");
            menu.classList.toggle("open");
        }
    </script>
</head>

<body>

<!-- ======= TOPBAR ======= -->
<div class="topbar">
    <!-- Bouton menu gauche -->
    <span class="menu-btn" onclick="toggleSideMenu()">☰</span>

    <!-- Logo + Nom -->
    <div class="brand-container">
        <img src="<?php echo $baseUrl; ?>/assets/img/a4.png" alt="Logo Assemblée">
        <h4 style="margin:0;">Assemblée Nationale</h4>
    </div>

    <!-- Logout button (right side) -->
    <div style="display: flex; gap: 10px; align-items: center;">

        <a href="<?php echo $baseUrl; ?>/about.php" class="btn btn-outline-light btn-sm">ℹ️ À propos</a>
        <a href="<?php echo $baseUrl; ?>/contact.php" class="btn btn-outline-light btn-sm">📧 Contactez-nous</a>
        <?php if (!empty($_SESSION['user'])): ?>
             <a href="<?php echo $baseUrl; ?>/modules/profiles/index.php" class="btn btn-outline-light btn-sm">👤 Mon profil</a>
             <a href="<?php echo $baseUrl; ?>/modules/auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Déconnexion</a>

        <?php else: ?>
            <a href="<?php echo $baseUrl; ?>/modules/auth/login.php" class="btn btn-outline-light btn-sm">🔐 Connexion</a>
        <?php endif; ?>
    </div>
</div>


<!-- ======= MENU LATERAL GAUCHE ======= -->
<div id="sideMenu" class="side-menu">

    <?php if (!empty($_SESSION['user'])): ?>

        <div class="menu-title">Navigation</div>
        <a href="<?php echo $baseUrl; ?>/index.php">🏠 Accueil</a>

        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
            <div class="menu-title">Administration</div>
            <a href="<?php echo $baseUrl; ?>/modules/admin/admin_home.php">📊 Tableau de bord</a>
            <a href="<?php echo $baseUrl; ?>/modules/admin/add_user.php">➕ Ajouter utilisateur</a>
            <a href="<?php echo $baseUrl; ?>/modules/admin/list_user.php">📋 Liste utilisateurs</a>
            <a href="<?php echo $baseUrl; ?>/modules/departments/index.php">🏢 Départements</a>

        <?php endif; ?>

        <div class="menu-title">Modules</div>
         <a href="<?php echo $baseUrl; ?>/modules/documents/index.php">📁 Documents</a>
         <a href="<?php echo $baseUrl; ?>/modules/agenda/index.php">🗓️ Agenda</a>
         <a href="<?php echo $baseUrl; ?>/modules/announcements/index.php">📢 Annonces</a>


        <?php if ($_SESSION['user']['role'] === 'user'): ?>
            <a href="<?php echo $baseUrl; ?>/modules/tickets/index.php">🎫Tickets</a>
        <?php endif; ?>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="<?php echo $baseUrl; ?>/modules/tickets/admin_ticket.php">🎫Tickets</a>
         <?php endif; ?>
        <a href="<?php echo $baseUrl; ?>/modules/workflows/index.php">🔄 Workflows</a>

        <div class="menu-title">Informations</div>
        <a href="<?php echo $baseUrl; ?>/about.php">ℹ️ À propos</a>
        <a href="<?php echo $baseUrl; ?>/contact.php">📧 Contactez-nous</a>

        <a href="<?php echo $baseUrl; ?>/modules/auth/logout.php" style="color:red;">🚪 Déconnexion</a>

    <?php else: ?>
        <div class="menu-title">Navigation</div>
        <a href="<?php echo $baseUrl; ?>/about.php">ℹ️ À propos</a>
        <a href="<?php echo $baseUrl; ?>/contact.php">📧 Contactez-nous</a>
        <a href="<?php echo $baseUrl; ?>/modules/auth/login.php">🔐 Connexion</a>
    <?php endif; ?>

</div>


<div class="container mt-4">
    
