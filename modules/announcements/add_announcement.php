<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

/* =========================
   VARIABLES
   ========================= */
$userId = $_SESSION['user']['id'];
$message = '';

/* Récupérer les départements */
$departments = $pdo->query("
    SELECT id, nom 
    FROM departments 
    ORDER BY nom
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   TRAITEMENT FORMULAIRE
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title   = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $published = isset($_POST['published']) ? 1 : 0;

    $department_id = isset($_POST['department_id']) && $_POST['department_id'] !== ''
        ? (int) $_POST['department_id']
        : null;

    if ($title === '') {
        $message = '<div class="alert alert-danger">Le titre est obligatoire.</div>';
    } else {

        /* INSERT ANNONCE */
        $stmt = $pdo->prepare("
            INSERT INTO announcements 
            (user_id, title, content, published, department_id, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $userId,
            $title,
            $content,
            $published,
            $department_id
        ]);

        /* =========================
           ENVOI EMAIL SI PUBLIÉ
           ========================= */
        if ($published) {

            // Charger config mail
            $mailConfig = [];
            if (file_exists(__DIR__ . '/../../includes/mail_config.php')) {
                $mailConfig = include __DIR__ . '/../../includes/mail_config.php';
            }

            // Sélection des utilisateurs concernés
            if ($department_id) {
                $usersStmt = $pdo->prepare("
                    SELECT nom, email 
                    FROM users 
                    WHERE email IS NOT NULL 
                      AND email <> ''
                      AND department_id = ?
                ");
                $usersStmt->execute([$department_id]);
            } else {
                // Tous les utilisateurs
                $usersStmt = $pdo->query("
                    SELECT nom, email 
                    FROM users 
                    WHERE email IS NOT NULL 
                      AND email <> ''
                ");
            }

            $users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

            // Charger PHPMailer
            $usePHPMailer = false;
            if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
                require_once __DIR__ . '/../../vendor/autoload.php';
                $usePHPMailer = class_exists('PHPMailer\\PHPMailer\\PHPMailer');
            }

            foreach ($users as $u) {
                if ($usePHPMailer) {
                    try {
                        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                        $mail->isSMTP();
                        $mail->Host       = $mailConfig['host'];
                        $mail->SMTPAuth   = true;
                        $mail->Username   = $mailConfig['username'];
                        $mail->Password   = $mailConfig['password'];
                        $mail->SMTPSecure = $mailConfig['secure'];
                        $mail->Port       = $mailConfig['port'];

                        $mail->setFrom(
                            $mailConfig['from_email'],
                            $mailConfig['from_name']
                        );

                        $mail->addAddress($u['email'], $u['nom']);
                        $mail->isHTML(true);
                        $mail->Subject = 'Nouvelle annonce - Intranet';
                        $mail->Body = nl2br(htmlspecialchars($content));

                        $mail->send();
                    } catch (Exception $e) {
                        // silencieux (log possible)
                    }
                }
            }
        }

        /* REDIRECTION PROPRE */
        header('Location: index.php?added=1');
        exit;
    }
}

/* =========================
   AFFICHAGE HTML
   ========================= */
$page_title = 'Nouvelle annonce';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h3>📢 Nouvelle annonce</h3>

    <?php echo $message; ?>

    <form method="post" class="card p-4 mt-3">

        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="content" class="form-control" rows="5"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Département</label>
            <select name="department_id" class="form-control">
                <option value="">🌍 Tous les départements</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id']; ?>">
                        <?= htmlspecialchars($d['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="published" id="published" checked>
            <label class="form-check-label" for="published">
                Publier et notifier par email
            </label>
        </div>

        <button class="btn btn-success w-100">Publier</button>
    </form>

    <a href="index.php" class="btn btn-link mt-3">← Retour</a>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
