<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Ajouter un utilisateur";
include __DIR__ . '/../../includes/header.php';

$message = "";

// Récupération des départements
$departments = $pdo->query("
    SELECT id, nom 
    FROM departments 
    ORDER BY nom
")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    $department_id = (!empty($_POST['department_id']))
        ? (int)$_POST['department_id']
        : null;

    if ($nom === '' || $email === '' || $password === '') {
        $message = "<div class='alert alert-danger'>Tous les champs obligatoires doivent être remplis.</div>";
    } else {

        // ✅ HASH DU MOT DE PASSE
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (nom, email, password, role, department_id)
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([$nom, $email, $hash, $role, $department_id])) {
            $message = "<div class='alert alert-success'>Utilisateur ajouté avec succès.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur lors de l’ajout de l’utilisateur.</div>";
        }
    }
}
?>

<h3>➕ Ajouter un utilisateur</h3>

<?= $message ?>

<form method="POST" class="card p-4 mt-3">

    <label>Nom</label>
    <input type="text" name="nom" class="form-control mb-2" required>

    <label>Email</label>
    <input type="email" name="email" class="form-control mb-2" required>

    <label>Mot de passe</label>
    <input type="password" name="password" class="form-control mb-2" required>

    <label>Rôle</label>
    <select name="role" class="form-control mb-3">
        <option value="user">Utilisateur</option>
        <option value="admin">Administrateur</option>
    </select>

    <label>Département</label>
    <select name="department_id" class="form-control mb-3">
        <option value="">— Aucun —</option>
        <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id']; ?>">
                <?= htmlspecialchars($d['nom']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-success w-100">Ajouter</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
