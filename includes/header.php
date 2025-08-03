<?php
// header.php

// Démarre la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protection d'accès : vérifier si l'utilisateur est connecté (optionnel, selon besoin)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mon Projet Hôpital</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
<header>
    <nav>
        <a href="../admin/dashboard.php">🏠 Accueil</a>
        <a href="../patients/index.php">Patients</a>
        <a href="../medecins/index.php">Médecins</a>
        <a href="../consultations/index.php">Consultations</a>
        <a href="../auth/logout.php">🚪 Déconnexion</a>
        <span>Connecté : <?= htmlspecialchars($_SESSION['username'] ?? 'Utilisateur inconnu') ?></span>
    </nav>
</header>
<main>


