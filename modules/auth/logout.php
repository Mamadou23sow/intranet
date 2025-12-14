<?php
// Détruit la session et redirige vers la page de connexion
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vider toutes les variables de session
$_SESSION = [];

// Supprimer le cookie de session si utilisé
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']
    );
}

// Détruire la session côté serveur
session_destroy();

// Utiliser BASE_URL si disponible pour une redirection cohérente
$loginUrl = 'login.php';
if (file_exists(__DIR__ . '/../../includes/auth.php')) {
    require_once __DIR__ . '/../../includes/auth.php';
    $loginUrl = BASE_URL . '/modules/auth/login.php?logged_out=1';
} else {
    $loginUrl = 'login.php?logged_out=1';
}

header('Location: ' . $loginUrl);
exit;
