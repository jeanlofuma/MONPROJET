
<?php

require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once '../config.php';


// Récupérer tous les patients
$stmt = $pdo->query('SELECT * FROM patient ORDER BY nom, prenom');
$patients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des patients</title>
    <style>
        body { font-family: Arial; margin: 2em; }
        table { width: 100%; border-collapse: collapse; margin-top: 1em; }
        th, td { border: 1px solid #ccc; padding: 0.6em; text-align: left; }
        th { background-color: #f2f2f2; }
        a.btn { background: #007bff; color: white; padding: 0.5em 1em; text-decoration: none; border-radius: 4px; }
        a.btn:hover { background: #0056b3; }
        .message { color: green; font-weight: bold; margin-top: 1em; }
    </style>
</head>
<head>
    <meta charset="UTF-8" />
    <title>Liste des patients</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<style>
    body { font-family: Arial, sans-serif; margin: 2em; background-color: #f4f4f4; }
    h1 { color: #333; }
    table { width: 100%; border-collapse: collapse; background: white; margin-top: 1em; }
    th, td { padding: 0.7em; border: 1px solid #ddd; text-align: left; }
    th { background-color: #f9f9f9; }

    .btn {
        display: inline-block;
        padding: 0.5em 1em;
        margin-right: 0.5em;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
    }
    .btn-add { background-color: #28a745; }
    .btn-edit { background-color: #007bff; }
    .btn-delete { background-color: #dc3545; }
    .btn:hover { opacity: 0.9; }

    .message {
        color: green;
        font-weight: bold;
        margin-top: 1em;
    }
</style>

<body>

<h1>Liste des patient</h1>

<!-- Message de confirmation -->
<?php if (!empty($_SESSION['message'])): ?>
    <p class="message"><?= htmlspecialchars($_SESSION['message']) ?></p>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<a href="patient_add.php" cclass="btn btn-add">➕ Ajouter un patient</a>
<a href="fiche_patient.php?id=<?= $row['id'] ?>">📝 Voir fiche</a>


<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['prenom']) ?></td>
            <td><?= htmlspecialchars($p['date_naissance']) ?></td>
            <td><?= htmlspecialchars($p['telephone']) ?></td>
            <td><?= htmlspecialchars($p['email']) ?></td>
            <td>
                <a href="patient_edit.php?id=<?= $p['id'] ?>">Modifier</a> |
                <a href="patient_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<a href="patient_add.php" class="btn btn-add">Ajouter un patient</a>
<a href="patient_edit.php?id=<?= $p['id'] ?>" class="btn btn-edit">Modifier</a>
<a href="patient_delete.php?id=<?= $p['id'] ?>" class="btn btn-delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>

</body>
</html>
