<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

if (!isset($_GET['id'])) {
    die("ID du patient manquant.");
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM patient WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    die("Patient non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche du patient</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .btn-print {
            background-color: #16a34a;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            float: right;
            margin-bottom: 1rem;
        }
        .btn-print:hover {
            background-color: #15803d;
        }
        .btn-retour {
            background-color: #1d4ed8;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            margin-top: 1.5rem;
        }
        .btn-retour:hover {
            background-color: #1e40af;
        }
        .patient-photo {
            max-width: 150px;
            display: block;
            margin: 1rem auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="patient-card">
    <a href="#" class="btn-print" onclick="window.print()">🖨️ Imprimer</a>
    <h2>Dossier du patient</h2>

    <?php if (!empty($patient['photo'])): ?>
        <a href="../uploads/<?= htmlspecialchars($patient['photo']) ?>" target="_blank">
            <img src="../uploads/<?= htmlspecialchars($patient['photo']) ?>" alt="Photo du patient" class="patient-photo">
        </a>
    <?php else: ?>
        <p style="text-align:center; color:#888;">Pas de photo disponible.</p>
    <?php endif; ?>

    <div class="patient-section">
        <h3>Informations de base</h3>
        <p><strong>Nom :</strong> <?= htmlspecialchars($patient['nom']) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($patient['prenom']) ?></p>
        <p><strong>Date de naissance :</strong> <?= htmlspecialchars($patient['date_naissance']) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($patient['telephone']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($patient['email']) ?></p>
    </div>

    <div class="patient-section">
        <h3>Informations supplémentaires</h3>
        <p><strong>Adresse :</strong> <?= htmlspecialchars($patient['adresse'] ?? '') ?></p>
        <p><strong>Sexe :</strong> <?= htmlspecialchars($patient['sexe'] ?? '') ?></p>
        <p><strong>Groupe sanguin :</strong> <?= htmlspecialchars($patient['groupe_sanguin'] ?? '') ?></p>
        <p><strong>Antécédents :</strong> <?= nl2br(htmlspecialchars($patient['antecedents'] ?? '')) ?></p>
    </div>

    <a href="../admin/dashboard.php" class="btn-retour">🏠 Retour au tableau de bord</a>
</div>

</body>
</html>
