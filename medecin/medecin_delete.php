
<?php
require_once '../auth/check_auth.php';
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare('DELETE FROM medecin WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: medecin_index.php');
exit;

