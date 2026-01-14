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
    <title><?= htmlspecialchars($page_title); ?></title>

    <link rel="stylesheet" href="<?= $baseUrl; ?>/assets/css/bootstrap.min.css">

    <style>
        body {
            padding-top: 80px;
            background:#f4f7fa;
        }

        /* ===== TOPBAR ===== */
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
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-container img {
            height: 36px;
        }

        /* ===== MENU LATERAL ===== */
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

        /* ===== OVERLAY ===== */
        .menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 1100;
            display: none;
        }

        .menu-overlay.show {
            display: block;
        }
    </style>

    <script>
        function openMenu() {
            document.getElementById('sideMenu').classList.add('open');
            document.getElementById('menuOverlay').classList.add('show');
        }

        function closeMenu() {
            document.getElementById('sideMenu').classList.remove('open');
            document.getElementById('menuOverlay').classList.remove('show');
        }

        function toggleSideMenu() {
            const menu = document.getElementById('sideMenu');
            menu.classList.contains('open') ? closeMenu() : openMenu();
        }
    </script>
</head>

<body>

<!-- OVERLAY -->
<div id="menuOverlay" class="menu-overlay" onclick="closeMenu()"></div>

<!-- TOPBAR -->
<div class="topbar">
    <span class="menu-btn" onclick="toggleSideMenu()">☰</span>

    <div class="brand-container">
        <img src="<?= $baseUrl; ?>/assets/img/a4.png">
        <h4 style="margin:0;">Assemblée Nationale</h4>
    </div>
   <div style="display: flex; gap: 10px; align-items: center;">

    <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'user'): ?>
        <a href="<?php echo $baseUrl; ?>/pages/contact.php"
           class="btn btn-outline-light btn-sm">
            📧 Contactez-nous
        </a>
    <?php endif; ?>
    <?php
    $unreadMessages = 0;

    if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
       $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
       $unreadMessages = (int)$stmt->fetchColumn();
   }
   ?>
    <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <a href="<?php echo $baseUrl; ?>/modules/admin/message/index.php"
           class="btn btn-outline-light btn-sm" >
                📩 Messages reçus
            <?php if ($unreadMessages > 0): ?>
               <span class="badge bg-danger ms-2">
               <?php echo $unreadMessages; ?>
               </span>
           <?php endif; ?>
        </a>
    <?php endif; ?>
    

    <?php if (!empty($_SESSION['user'])): ?>
        <a href="<?php echo $baseUrl; ?>/modules/profiles/index.php"
           class="btn btn-outline-light btn-sm">
            👤 Mon profil
        </a>
        <a href="<?php echo $baseUrl; ?>/modules/auth/logout.php"
           class="btn btn-outline-light btn-sm">
            🚪 Déconnexion
        </a>
    <?php else: ?>
        <a href="<?= $baseUrl; ?>/about.php" class="btn btn-outline-light btn-sm">ℹ️ À propos</a>
        <a href="<?= $baseUrl; ?>/pages/contact.php" class="btn btn-outline-light btn-sm">📧 Contact</a>
        <a href="<?php echo $baseUrl; ?>/modules/auth/login.php"class="btn btn-outline-light btn-sm"> 🔐 Connexion</a>
        


    <?php endif; ?>

</div>

</div>

<!-- MENU LATERAL -->
<div id="sideMenu" class="side-menu">

<?php if (!empty($_SESSION['user'])): ?>

    <div class="menu-title">Navigation</div>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/user/user_home.php">🏠 Accueil</a>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <div class="menu-title">Administration</div>
        <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/admin/admin_home.php">📊 Dashboard</a>
        <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/admin/list_user.php">📋 Utilisateurs</a>
        <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/departments/index.php">🏢 Départements</a>
        <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/admin/message/index.php" class="nav-link">
    📩 Messages
    <?php if ($unreadMessages > 0): ?>
        <span class="badge bg-danger ms-2">
            <?php echo $unreadMessages; ?>
        </span>
    <?php endif; ?>
    </a>

    <?php endif; ?>

    <div class="menu-title">Modules</div>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/documents/index.php">📁 Documents</a>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/agenda/index.php">🗓️ Agenda</a>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/announcements/index.php">📢 Annonces</a>

    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/auth/logout.php" style="color:red;">🚪 Déconnexion</a>

<?php else: ?>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/about.php">ℹ️ À propos</a>
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/pages/contact.php">📧 Contact</a>   
    <a onclick="closeMenu()" href="<?= $baseUrl; ?>/modules/auth/login.php">🔐 Connexion</a>
     
<?php endif; ?>

</div>

<div class="container mt-4">
