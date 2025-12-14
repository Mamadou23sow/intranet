<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

// IMPORTANT : NE PAS INCLURE HEADER AVANT LE TRAITEMENT
$page_title = 'Nouvelle annonce';

$userId = $_SESSION['user']['id'];
$message = '';

/* ========================================================================
   TRAITEMENT DU FORMULAIRE
   ======================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $published = isset($_POST['published']) ? 1 : 0;

    if (empty($title)) {
        $message = '<div class="alert alert-danger">Le titre est requis.</div>';
    } else {

        // Insérer l'annonce
        $stmt = $pdo->prepare('INSERT INTO announcements (user_id, title, content, published) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $title, $content, $published]);

        /* ==============================
           ENVOI EMAIL SI PUBLIÉE
        =============================== */
        if ($published == 1) {

            // Récupérer les emails
            $mailStmt = $pdo->query("SELECT nom, email FROM users WHERE email IS NOT NULL AND email <> ''");
            $users = $mailStmt->fetchAll(PDO::FETCH_ASSOC);
            $failed = [];

            // Charger la configuration SMTP
            $mailConfig = [];
            if (file_exists(__DIR__ . '/../../includes/mail_config.php')) {
                $mailConfig = include __DIR__ . '/../../includes/mail_config.php';
            }

            // Sujet + texte brut
            $subject = 'Assemblee National, Nouvelle annonce : ' . $title;
            $plain = "Nouvelle annonce sur l'intranet :\n\n" . strip_tags($content);

            // Charger PHPMailer si présent
            $usePHPMailer = false;
            if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
                require_once __DIR__ . '/../../vendor/autoload.php';
                if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
                    $usePHPMailer = true;
                }
            }

            // Charger template HTML
            $author = $pdo->query("SELECT nom FROM users WHERE id = $userId")->fetchColumn();
            $publishedAt = date('d/m/Y H:i');

            if (file_exists(__DIR__ . '/../../includes/email_templates/announcement.php')) {
                include_once __DIR__ . '/../../includes/email_templates/announcement.php';
                $html = generate_announcement_email($title, $content, $author, $publishedAt);
            } else {
                $html = "<h2>" . htmlspecialchars($title) . "</h2><p>" . nl2br(htmlspecialchars($content)) . "</p>";
            }

            /* ==============================
               ENVOI AVEC PHPMailer
            =============================== */
            if ($usePHPMailer) {
                foreach ($users as $u) {

                    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                    try {
                        // Config SMTP
                        if (!empty($mailConfig)) {
                            $mail->isSMTP();
                            $mail->Host = $mailConfig['host'];
                            $mail->SMTPAuth = !empty($mailConfig['auth']);
                            $mail->Username = $mailConfig['username'];
                            $mail->Password = $mailConfig['password'];
                            $mail->SMTPSecure = !empty($mailConfig['secure']) ? $mailConfig['secure'] : '';
                            $mail->Port = !empty($mailConfig['port']) ? $mailConfig['port'] : 587;
                            $mail->SMTPDebug = !empty($mailConfig['debug']) ? $mailConfig['debug'] : 0;
                        }

                        // Expéditeur
                        $fromEmail = !empty($mailConfig['from_email']) ? $mailConfig['from_email'] : 'no-reply@intranet.local';
                        $fromName  = !empty($mailConfig['from_name'])  ? $mailConfig['from_name']  : 'Intranet';
                        $mail->setFrom($fromEmail, $fromName);

                        // Destinataire
                        $mail->addAddress($u['email'], $u['nom']);

                        // Contenu
                        $mail->isHTML(true);
                        $mail->Subject = $subject;
                        $mail->Body = $html;
                        $mail->AltBody = $plain;

                        $mail->send();

                    } catch (Exception $e) {
                        $failed[] = $u['email'];
                    }
                }

            } else {
                /* ==============================
                   ENVOI VIA mail() en fallback
                =============================== */
                $siteFrom = !empty($mailConfig['from_email']) ? $mailConfig['from_email'] : 'no-reply@intranet.local';

                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: $siteFrom\r\n";

                foreach ($users as $u) {
                    $ok = @mail($u['email'], $subject, $html, $headers);
                    if (!$ok) $failed[] = $u['email'];
                }
            }

            // Enregistrer les échecs
            if (!empty($failed)) {
                if (!is_dir(__DIR__ . '/../../logs')) mkdir(__DIR__ . '/../../logs', 0777, true);
                file_put_contents(
                    __DIR__ . '/../../logs/announcements_mail.log',
                    date('Y-m-d H:i:s') . " - send_announcement_failed: " . implode(',', $failed) . "\n",
                    FILE_APPEND
                );
            }
        }

        // REDIRECTION SANS ERREUR DE HEADER
        header('Location: index.php?added=1');
        exit;
    }
}

/* ========================================================================
   AFFICHAGE PAGE HTML (APRÈS TRAITEMENT)
   ======================================================================== */
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>Nouvelle annonce</h3>
    <?php echo $message; ?>

    <form method="POST" class="card p-3 mt-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control mb-2" required>

        <label>Contenu</label>
        <textarea name="content" class="form-control mb-2" rows="6"></textarea>

        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="published" name="published" checked>
            <label class="form-check-label" for="published">Publier immédiatement</label>
        </div>

        <button class="btn btn-success w-100">Publier</button>
    </form>

    <a href="index.php" class="btn btn-link mt-3">← Retour aux annonces</a>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
