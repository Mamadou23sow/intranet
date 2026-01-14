<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$page_title = "Documents internes";
include __DIR__ . '/../../includes/header.php';

/* =========================
   INFOS UTILISATEUR
   ========================= */
$user_role = $_SESSION['user']['role'];
$user_dept = isset($_SESSION['user']['department_id'])
    ? (int)$_SESSION['user']['department_id']
    : 0;

/* =========================
   RÉCUPÉRATION DES DOCUMENTS
   ========================= */
if ($user_role === 'admin') {

    // Admin → tous les documents
    $stmt = $pdo->query("
        SELECT d.*, dp.nom AS dept_name
        FROM documents d
        LEFT JOIN departments dp ON d.department_id = dp.id
        ORDER BY d.created_at DESC
    ");
    $docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {

    // User → son département + tous
    $stmt = $pdo->prepare("
        SELECT d.*, dp.nom AS dept_name
        FROM documents d
        LEFT JOIN departments dp ON d.department_id = dp.id
        WHERE d.department_id = 0 OR d.department_id = ?
        ORDER BY d.created_at DESC
    ");
    $stmt->execute([$user_dept]);
    $docs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<h2 class="mb-3">📁 Documents internes</h2>

<?php if (isset($_GET['uploaded'])): ?>
    <div class="alert alert-success">Document ajouté avec succès.</div>
<?php endif; ?>
<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Document modifié avec succès.</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Document supprimé avec succès.</div>
<?php endif; ?>

<div class="card p-3 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <input type="text" class="form-control w-50" placeholder="Rechercher..." disabled>

        <?php if ($user_role === 'admin'): ?>
            <a href="charger.php" class="btn btn-success">➕ Ajouter un document</a>
        <?php endif; ?>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Département</th>
                <th>Taille</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($docs)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Aucun document disponible
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($docs as $d): ?>
            <tr>
                <td><?php echo htmlspecialchars($d['titre']); ?></td>
                <td><?php echo htmlspecialchars($d['categorie']); ?></td>
                <td>
                    <?php
                        if ((int)$d['department_id'] === 0) {
                            echo "🌍 Tous";
                        } else {
                            echo htmlspecialchars($d['dept_name']);
                        }
                    ?>
                </td>
                <td><?php echo number_format($d['taille'] / 1024, 1); ?> Ko</td>
                <td><?php echo $d['created_at']; ?></td>
                <td>
                    <a href="download.php?id=<?php echo $d['id']; ?>"
                       class="btn btn-secondary btn-sm">⬇</a>

                    <a href="view.php?id=<?php echo $d['id']; ?>"
                       class="btn btn-outline-primary btn-sm">👁</a>

                    <?php if ($user_role === 'admin'): ?>
                        <a href="edit.php?id=<?php echo $d['id']; ?>"
                           class="btn btn-warning btn-sm">✏️</a>

                        <a href="delete.php?id=<?php echo $d['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer ce document ?');">🗑️</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
