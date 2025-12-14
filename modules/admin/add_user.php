<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$page_title = "Ajouter un utilisateur";
include __DIR__ . '/../../includes/header.php';

$message = "";
$departments = $pdo->query("SELECT id, nom FROM departments ORDER BY nom")
                   ->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    $department_id = isset($_POST['department_id']) && $_POST['department_id'] !== ''
    ? intval($_POST['department_id'])
    : null;

    $stmt = $pdo->prepare("
    INSERT INTO users (nom, email, password, role, department_id)
    VALUES (?, ?, ?, ?, ?)
   ");

    $stmt->execute([
    $nom,
    $email,
    $password,
    $role,
    $department_id
  ]);


    // Hash du mot de passe
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = $pdo->prepare("INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, ?)");
    if ($sql->execute([$nom, $email, $hash, $role])) {
        $message = "<div class='alert alert-success'>Utilisateur ajouté avec succès !</div>";
    } else {
        $message = "<div class='alert alert-danger'>Erreur lors de l’ajout.</div>";
    }
    
}
?>

<h3>Ajouter un utilisateur</h3>
<?php echo $message; ?>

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
    <select name="department_id" class="form-control mb-2">
    <option value="">— Aucun —</option>
    <?php foreach ($departments as $d): ?>
        <option value="<?php echo $d['id']; ?>">
            <?php echo htmlspecialchars($d['nom']); ?>
        </option>
    <?php endforeach; ?>
   </select>


    <button class="btn btn-success w-100">Ajouter</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
