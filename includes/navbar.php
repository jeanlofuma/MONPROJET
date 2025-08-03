<!-- includes/navbar.php -->
<?php
// navbar.php

// Pour éviter d’appeler session_start plusieurs fois, tu peux aussi gérer ça dans un fichier commun
?>

<style>
  nav {
    background-color: #1f2937;
    padding: 10px 20px;
    color: white;
    font-family: Arial, sans-serif;
    display: flex;
    align-items: center;
    gap: 15px;
  }
  nav a {
    color: #cbd5e0;
    text-decoration: none;
    font-weight: bold;
  }
  nav a:hover {
    color: white;
  }
  nav span {
    margin-left: auto;
    font-weight: normal;
  }
</style>

<nav>
  <a href="../admin/dashboard.php">🏠 Accueil</a>
  <a href="../patients/patient_add.php">➕ Ajouter un patient</a>
  <a href="../patients/index.php">Liste des patients</a>
  <a href="../medecins/index.php">Médecins</a>
  <a href="../consultations/index.php">Consultations</a>
  <span>Connecté : <?= htmlspecialchars($_SESSION['username'] ?? 'Utilisateur inconnu') ?></span>
  <a href="../auth/logout.php">🚪 Déconnexion</a>
</nav>
