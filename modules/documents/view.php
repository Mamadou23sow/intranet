<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$id = intval($_GET['id']);

$sql = $pdo->prepare("SELECT * FROM documents WHERE id=?");
$sql->execute([$id]);
$doc = $sql->fetch();

$page_title = "Document : " . $doc['titre'];
include __DIR__ . '/../../includes/header.php';
?>

<h2>📄 <?= htmlspecialchars($doc['titre']); ?></h2>

<ul>
    <li><b>Catégorie :</b> <?= htmlspecialchars($doc['categorie']); ?></li>
    <li><b>Taille :</b> <?= number_format($doc['taille']/1024, 1) ?> Ko</li>
    <li><b>Date :</b> <?= $doc['created_at']; ?></li>
</ul>

<a href="download.php?id=<?= $doc['id']; ?>" class="btn btn-primary">⬇ Télécharger</a>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
