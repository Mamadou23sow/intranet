<?php
// 1. Inclusions des fichiers de base (Remontée de 3 niveaux)
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_admin();

// 2. Chargement de la configuration mail
$mailConfig = require __DIR__ . '/../../../includes/mail_config.php';

// 3. Chargement de PHPMailer via le dossier VENDOR
// On utilise l'autoloader qui gère tout seul l'ordre des fichiers
require_once __DIR__ . '/../../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ===========================
   INITIALISATION ET RÉCUPÉRATION
=========================== */
$reply = '';      
$error = '';
$success = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Récupérer le message original
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    header('Location: index.php');
    exit;
}

/* ===========================
   TRAITEMENT DU FORMULAIRE
=========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = isset($_POST['reply']) ? trim($_POST['reply']) : '';
    
    if ($reply === '') {
        $error = "Le message de réponse est vide.";
    } else {
        $mail = new PHPMailer(true);

        try {
            // Configuration SMTP à partir de ton fichier conf_mail.php
            $mail->isSMTP();
            $mail->Host       = $mailConfig['host'];
            $mail->SMTPAuth   = $mailConfig['auth'];
            $mail->Username   = $mailConfig['username'];
            $mail->Password   = $mailConfig['password'];
            $mail->SMTPSecure = ($mailConfig['secure'] === 'tls') ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $mailConfig['port'];
            $mail->CharSet    = 'UTF-8';

            // Destinataires
            $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);
            $mail->addAddress($message['email'], $message['nom']);

            // Contenu de l'email
            $mail->isHTML(true); 
            $mail->Subject = "Réponse - Intranet Assemblée Nationale";
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #ddd; padding: 20px;'>
                    <h3 style='color: #2c3e50;'>Bonjour " . htmlspecialchars($message['nom']) . ",</h3>
                    <p>Voici une réponse à votre message envoyé le " . date('d/m/Y', strtotime($message['created_at'])) . " :</p>
                    <div style='background: #f4f4f4; padding: 15px; border-left: 5px solid #27ae60;'>
                        " . nl2br(htmlspecialchars($reply)) . "
                    </div>
                    <p>Cordialement,<br><strong>L'administration</strong></p>
                </div>
            ";

            $mail->send();

            // Si succès : Mise à jour du statut dans la base de données
            $update = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
            $update->execute([$id]);

            $success = "Réponse envoyée avec succès à " . htmlspecialchars($message['email']);
            $reply = ''; // On vide le textarea
        } catch (Exception $e) {
            $error = "L'envoi a échoué. Erreur : {$mail->ErrorInfo}";
        }
    }
}

$page_title = "Répondre au message";
include __DIR__ . '/../../../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>✉️ Répondre à : <span class="text-primary"><?= htmlspecialchars($message['email']); ?></span></h4>
        <a href="index.php" class="btn btn-outline-secondary">← Retour</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm"><?= $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm"><?= $success; ?></div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm border-left-success">
        <div class="card-header bg-light">
            <strong>Message de <?= htmlspecialchars($message['nom']); ?></strong>
            <span class="float-end text-muted small"><?= date('d/m/Y H:i', strtotime($message['created_at'])); ?></span>
        </div>
        <div class="card-body">
            <p class="card-text text-dark"><?= nl2br(htmlspecialchars($message['message'])); ?></p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Votre réponse :</label>
                    <textarea name="reply" class="form-control" rows="8" placeholder="Écrivez votre message ici..." required><?= htmlspecialchars($reply); ?></textarea>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-success px-5">🚀 Envoyer la réponse</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>