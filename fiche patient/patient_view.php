<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

if (!isset($_GET['id'])) {
    echo "ID du patient manquant.";
    exit;
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM patient WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    echo "Patient introuvable.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche Patient</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .patient-card {
            max-width: 700px;
            margin: 2rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', sans-serif;
        }

        .patient-card h2 {
            text-align: center;
            color: #1d4ed8;
            margin-bottom: 1.5rem;
        }

        .patient-section {
            margin-bottom: 1.5rem;
        }

        .patient-section h3 {
            color: #2563eb;
            font-size: 1.1rem;
            border-bottom: 1px solid #ddd;
            padding-bottom: 0.3rem;
        }

        .patient-section p {
            font-size: 1rem;
            margin: 0.4rem 0;
        }

        .patient-photo {
            display: block;
            margin: 0 auto 1rem;
            max-width: 150px;
            border-radius: 8px;
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            background: #1d4ed8;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
<div class="patient-card">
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

    <div class="btn-group">
        <a href="index.php" class="btn">⬅️ Retour</a>
        <button onclick="window.print()" class="btn">🖨️ Imprimer</button>
    </div>
</div>
</body>
</html>


