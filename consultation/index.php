
<?php
require_once '../includes/header.php';
require_once __DIR__ . '/../config.php';

// Récupérer les consultations avec nom patient et médecin
$sql = "SELECT c.id, c.date_consultation, c.motif, 
               p.nom AS patient_nom, m.nom AS medecin_nom
        FROM consultation c
        JOIN patient p ON c.patient_id = p.id
        JOIN medecin m ON c.medecin_id = m.id
        ORDER BY c.date_consultation DESC";

$stmt = $pdo->query($sql);
$consultations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consultations</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Liste des consultations</h1>
<a href="consultation_add.php" class="btn btn-add">Ajouter une consultation</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Médecin</th>
            <th>Date</th>
            <th>Motif</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($consultations as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['id']) ?></td>
            <td><?= htmlspecialchars($c['patient_nom']) ?></td>
            <td><?= htmlspecialchars($c['medecin_nom']) ?></td>
            <td><?= htmlspecialchars($c['date_consultation']) ?></td>
            <td><?= htmlspecialchars($c['motif']) ?></td>
            <td>
                <a href="consultation_edit.php?id=<?= $c['id'] ?>" class="btn btn-edit">Modifier</a>
                <a href="consultation_delete.php?id=<?= $c['id'] ?>" class="btn btn-delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>

