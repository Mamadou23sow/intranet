<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$errors = [];

/* =========================
   TRAITEMENT DU FORMULAIRE
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';

    if ($titre === '') {
        $errors[] = "Le titre est requis.";
    }

    if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Erreur lors de l'envoi du fichier.";
    }

    if (empty($errors)) {

        $file = $_FILES['fichier'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowed = ['pdf','doc','docx','xls','xlsx','ppt','pptx','txt','jpg','jpeg','png'];
        if (!in_array($ext, $allowed)) {
            $errors[] = "Type de fichier non autorisé.";
        }

        if ($file['size'] > 10 * 1024 * 1024) {
            $errors[] = "Fichier trop volumineux (10MB max).";
        }

        if (empty($errors)) {

            $uploadDir = __DIR__ . '/../../uploads/documents/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Compatible PHP ancien (pas random_bytes)
            $storedName = time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($file['tmp_name'], $uploadDir . $storedName)) {

                $stmt = $pdo->prepare("
                    INSERT INTO documents (titre, categorie, fichier, taille, uploaded_by, created_at)
                    VALUES (?, ?, ?, ?, ?, NOW())
                ");

                $stmt->execute([
                    $titre,
                    $categorie,
                    $storedName,
                    $file['size'],
                    $_SESSION['user']['id']
                ]);

                // ✅ REDIRECTION AVANT TOUT HTML
                header('Location: index.php?uploaded=1');
                exit;
            } else {
                $errors[] = "Impossible d'enregistrer le fichier.";
            }
        }
    }
}

/* =========================
   AFFICHAGE HTML (APRÈS)
   ========================= */

$page_title = "Ajouter un document";
include __DIR__ . '/../../includes/header.php';
?>

<h2>➕ Ajouter un document</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="titre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <input type="text" name="categorie" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Fichier</label>
        <input type="file" name="fichier" class="form-control" required>
    </div>

    <button class="btn btn-primary">Téléverser</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
