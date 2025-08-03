

<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
$erreur = '';

if (!$id) {
    header('Location: medecin_index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM medecin WHERE id = ?');
$stmt->execute([$id]);
$medecin = $stmt->fetch();

if (!$medecin) {
    echo "Médecin introuvable.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $specialite = trim($_POST['specialite'] ?? '');

    if ($nom && $specialite) {
        $stmt = $pdo->prepare('UPDATE medecin SET nom = ?, specialite = ? WHERE id = ?');
        $stmt->execute([$nom, $specialite, $id]);
        header('Location: medecin_index.php');
        exit;
    } else {
        $erreur = "Tous les champs sont obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un médecin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h1>Modifier un médecin</h1>

<?php if ($erreur): ?>
<p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($medecin['nom']) ?>" required>

    <label>Spécialité :</label>
    <input type="text" name="specialite" value="<?= htmlspecialchars($medecin['specialite']) ?>" required>

    <input type="submit" value="Enregistrer" class="btn btn-edit">
</form>
</body>
</html>

