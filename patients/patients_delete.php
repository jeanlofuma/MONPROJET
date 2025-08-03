
<?php
require_once '../auth/check_auth.php';     
require_once '../includes/navbar.php';     
require_once __DIR__ . '/../config.php';              
?>

<?php

session_start();

$id = $_GET['id'] ?? null;

// Vérifie que l'ID est présent et est un entier
if (!$id || !is_numeric($id)) {
    $_SESSION['message'] = "ID invalide pour la suppression.";
    header('Location: patient_index.php');
    exit;
}

// Vérification facultative du rôle (admin ou réceptionniste)
if ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'receptionniste') {
    $_SESSION['message'] = "Vous n'avez pas l'autorisation de supprimer des patients.";
    header('Location: patient_index.php');
    exit;
}

// Suppression
$stmt = $pdo->prepare('DELETE FROM patient WHERE id = ?');
$stmt->execute([$id]);

$_SESSION['message'] = "Patient supprimé avec succès.";
header('Location: patient_index.php');
exit;

