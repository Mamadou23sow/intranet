<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$errors = [];

/* =========================
   RÉCUPÉRATION DES DÉPARTEMENTS
   ========================= */
$departments = $pdo->query("SELECT id, nom FROM departments ORDER BY nom")
                   ->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   TRAITEMENT DU FORMULAIRE
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
    $department_id = isset($_POST['department_id']) ? (int)$_POST['department_id'] : 0;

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

            // Compatible PHP ancien
            $storedName = time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($file['tmp_name'], $uploadDir . $storedName)) {

                $stmt = $pdo->prepare("
                    INSERT INTO documents 
                    (titre, fichier, categorie, taille, uploaded_by, created_at, department_id)
                    VALUES (?, ?, ?, ?, ?, NOW(), ?)
                ");

                $stmt->execute([
                    $titre,
                    $storedName,
                    $categorie,
                    $file['size'],
                    $_SESSION['user']['id'],
                    $department_id
                ]);

                header('Location: index.php?uploaded=1');
                exit;

            } else {
                $errors[] = "Impossible d'enregistrer le fichier.";
            }
        }
    }
}

/* =========================
   AFFICHAGE HTML
   ========================= */
$page_title = "Ajouter un document";
include __DIR__ . '/../../includes/header.php';
?>

<h2>➕ Ajouter un document</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card p-3">

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="titre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <input type="text" name="categorie" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Département</label>
        <select name="department_id" class="form-control" required>
            <option value="0">🌍 Tous les départements</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?php echo $d['id']; ?>">
                    <?php echo htmlspecialchars($d['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fichier</label>
        <input type="file" name="fichier" class="form-control" required>
    </div>

    <button class="btn btn-primary">Téléverser</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
