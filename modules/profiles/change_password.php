<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.php?error=file');
    exit;
}

$allowed = ['jpg','jpeg','png'];
$ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    header('Location: index.php?error=type');
    exit;
}

$uploadDir = __DIR__ . '/../../uploads/avatars/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$filename = time() . '_' . uniqid() . '.' . $ext;

if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $filename)) {
    header('Location: index.php?error=upload');
    exit;
}

// Mise à jour DB
$stmt = $pdo->prepare("UPDATE users SET avatar=? WHERE id=?");
$stmt->execute([$filename, $_SESSION['user']['id']]);

// Mise à jour session
$_SESSION['user']['avatar'] = $filename;

header('Location: index.php?updated=1');
exit;
