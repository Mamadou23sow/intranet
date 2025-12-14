<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupération utilisateur avant affichage HTML
$sql = $pdo->prepare("SELECT * FROM users WHERE id=?");
$sql->execute([$id]);
$user = $sql->fetch(PDO::FETCH_ASSOC);
$departments = $pdo->query("SELECT id, nom FROM departments ORDER BY nom")
                   ->fetchAll(PDO::FETCH_ASSOC);

if (!$user) {
    // Redirection AVANT header.php
    header("Location: list_users.php?error=not_found");
    exit;
}

// MISE À JOUR AVANT HTML

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = $pdo->prepare("UPDATE users SET nom=?, email=?, password=?, role=? WHERE id=?");
        $sql->execute([$nom, $email, $password, $role, $id]);
    } else {
        $sql = $pdo->prepare("UPDATE users SET nom=?, email=?, role=? WHERE id=?");
        $sql->execute([$nom, $email, $role, $id]);
    }
    $department_id = isset($_POST['department_id']) && $_POST['department_id'] !== ''
    ? intval($_POST['department_id'])
    : null;

    $pdo->prepare("
    UPDATE users 
    SET nom=?, email=?, role=?, department_id=?
    WHERE id=?
    ")->execute([
    $nom,
    $email,
    $role,
    $department_id,
    $id
    ]);


    // REDIRECTION AVANT header.php = OK
    header("Location: list_user.php?updated=1");
    exit;
}

$page_title = "Modifier un utilisateur";
include __DIR__ . '/../../includes/header.php';
?>

<h3 class="mb-4">✏️ Modifier l’utilisateur</h3>

<form method="POST" class="card p-4 shadow-sm">

    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control mb-3" 
           value="<?php echo htmlspecialchars($user['nom']); ?>" required>

    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control mb-3"
           value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label class="form-label">Nouveau mot de passe (laisser vide si inchangé)</label>
    <input type="password" name="password" class="form-control mb-3">

    <label class="form-label">Rôle</label>
    <select name="role" class="form-select mb-3">
        <option value="user"  <?php if($user['role']=="user") echo "selected"; ?>>Utilisateur</option>
        <option value="admin" <?php if($user['role']=="admin") echo "selected"; ?>>Administrateur</option>
    </select>
    <label>Département</label>
    <select name="department_id" class="form-control mb-2">
    <option value="">— Aucun —</option>
    <?php foreach ($departments as $d): ?>
        <option value="<?php echo $d['id']; ?>"
            <?php if ($user['department_id'] == $d['id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($d['nom']); ?>
        </option>
    <?php endforeach; ?>
    </select>



    <button class="btn btn-success w-100">💾 Enregistrer</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
