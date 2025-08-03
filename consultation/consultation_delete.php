
<?php
require_once '../auth/check_auth.php';
require_once __DIR__ . '/../config.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: consultation_index.php');
    exit;
}

$id = $_GET['id'];

// Sécurité : vérifier que la consultation existe
$stmt = $pdo->prepare("SELECT * FROM consultation WHERE id = ?");
$stmt->execute([$id]);
$consultation = $stmt->fetch();

if (!$consultation) {
    header('Location: consultation_index.php');
    exit;
}

// Supprimer la consultation
$stmt = $pdo->prepare("DELETE FROM consultation WHERE id = ?");
$stmt->execute([$id]);

// Rediriger vers la liste
header('Location: consultation_index.php');
exit;
