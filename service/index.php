<?php
require_once '../config.php';
require_once '../includes/header.php';

// Récupérer tous les services
$stmt = $pdo->query("SELECT id, nom, description FROM service");
$services = $stmt->fetchAll();
?>

<h1>Page d'accueil (liste de tous les services)</h1>

<a href="service_add.php">➕ Ajouter un service</a>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom du service</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($services as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['description'] ?? '') ?></td>
            <td>
                <a href="service_edit.php?id=<?= $row['id'] ?>">✏️ Modifier</a>
                <a href="service_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce service ?')">🗑️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
