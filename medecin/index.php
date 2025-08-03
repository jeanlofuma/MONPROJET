
<?php
require_once '../includes/header.php';
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query('SELECT * FROM medecin ORDER BY nom');
$medecins = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des médecins</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Liste des médecins</h1>

<a href="medecin_add.php" class="btn btn-add">➕ Ajouter un médecin</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Spécialité</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($medecins as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['id']) ?></td>
            <td><?= htmlspecialchars($m['nom']) ?></td>
            <td><?= htmlspecialchars($m['specialite']) ?></td>
            <td>
                <a href="medecin_edit.php?id=<?= $m['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
                <a href="medecin_delete.php?id=<?= $m['id'] ?>" class="btn btn-delete" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>

