<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

if (!isset($_GET['id'])) {
    echo "ID de consultation manquant.";
    exit;
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("
    SELECT c.*, 
           p.nom AS patient_nom, p.prenom AS patient_prenom,
           m.nom AS medecin_nom, m.prenom AS medecin_prenom
    FROM consultation c
    JOIN patient p ON c.patient_id = p.id
    JOIN medecin m ON c.medecin_id = m.id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$consultation = $stmt->fetch();

if (!$consultation) {
    echo "Consultation introuvable.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche Consultation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .consultation-card {
            max-width: 700px;
            margin: 2rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', sans-serif;
        }

        .consultation-card h2 {
            color: #1d4ed8;
            text-align: center;
            margin-bottom: 1rem;
        }

        .consultation-section {
            margin-bottom: 1.5rem;
        }

        .consultation-section p {
            font-size: 1rem;
            margin: 0.4rem 0;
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

<div class="consultation-card">
    <h2>Fiche de Consultation</h2>

    <div class="consultation-section">
        <p><strong>Patient :</strong> <?= htmlspecialchars($consultation['patient_nom']) ?> <?= htmlspecialchars($consultation['patient_prenom']) ?></p>
        <p><strong>Médecin :</strong> Dr. <?= htmlspecialchars($consultation['medecin_nom']) ?> <?= htmlspecialchars($consultation['medecin_prenom']) ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($consultation['date_consultation']) ?></p>
        <p><strong>Motif :</strong> <?= nl2br(htmlspecialchars($consultation['motif'])) ?></p>
        <p><strong>Tension artérielle :</strong> <?= htmlspecialchars($consultation['tension']) ?></p>
        <p><strong>Diagnostic :</strong> <?= nl2br(htmlspecialchars($consultation['diagnostic'])) ?></p>
    </div>

    <div class="btn-group">
        <a href="consultation_index.php" class="btn">⬅️ Retour</a>
        <button onclick="window.print()" class="btn">🖨️ Imprimer</button>
    </div>
</div>

</body>
</html>

