
<?php

require_once '../includes/navbar.php';     // Afficher la barre de navigation
require_once __DIR__ . '/../config.php';             // Connexion à la base de données
?>

<?php
// Connexion à la base de données
$mysqli = new mysqli("localhost", "root", "", "hopital");
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

// Vérifie si un ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du service manquant.");
}

$id = (int) $_GET['id'];

// Suppression du service
$stmt = $mysqli->prepare("DELETE FROM services WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: services_index.php?message=Service supprimé");
    exit;
} else {
    die("Erreur lors de la suppression : " . $stmt->error);
}
?>

//Formulaire pour supprimer un service 
<?php
require_once '../auth/check_auth.php';
require_once '../config.php';

if (!isset($_GET['id'])) {
    header("Location: services_index.php");
    exit;
}

$id = (int)$_GET['id'];

// Supprimer le service
$stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
$stmt->execute([$id]);

header("Location: services_index.php");
exit;
