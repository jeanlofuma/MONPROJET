
<?php

require_once '../includes/navbar.php';     // Afficher la barre de navigation
require_once __DIR__ . '/../config.php';            // Connexion à la base de données
?>

<?php
// Connexion à la base de données
$mysqli = new mysqli("localhost", "root", "", "hopital");
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

// Vérifie si un ID est passé
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du service manquant.");
}

$id = (int) $_GET['id'];
$message = "";

// Traitement du formulaire de modification
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);

    if (!empty($nom)) {
        $stmt = $mysqli->prepare("UPDATE services SET nom = ? WHERE id = ?");
        $stmt->bind_param("si", $nom, $id);

        if ($stmt->execute()) {
            $message = "✅ Service mis à jour avec succès.";
        } else {
            $message = "❌ Erreur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "❌ Le nom du service ne peut pas être vide.";
    }
}

// Récupère les infos du service à modifier
$stmt = $mysqli->prepare("SELECT nom FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nom_service);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Service</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        label, input { display: block; margin: 10px 0; }
        input[type="text"] { padding: 8px; width: 300px; }
        input[type="submit"] { padding: 8px 16px; }
        .message { margin: 20px 0; color: green; }
        a { text-decoration: none; }
    </style>
</head>
<link rel="stylesheet" href="../css/style.css">

<body>
    <h2>✏️ Modifier le service</h2>

    <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="nom">Nom du service :</label>
        <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($nom_service) ?>" required>

        <input type="submit" value="Enregistrer les modifications">
    </form>

    <p><a href="services_index.php">← Retour à la liste des services</a></p>
</body>
</html>

//Formulaire pour editer un service
<?php
require_once '../auth/check_auth.php';
require_once '../config.php';

if (!isset($_GET['id'])) {
    header("Location: services_index.php");
    exit;
}

$id = (int)$_GET['id'];

// Récupérer le service existant
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    echo "Service introuvable.";
    exit;
}

$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];

    if ($nom && $description) {
        $stmt = $pdo->prepare("UPDATE services SET nom=?, description=? WHERE id=?");
        $stmt->execute([$nom, $description, $id]);
        header("Location: services_index.php");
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
    <title>Modifier un service</title>
</head>
<body>
    <h1>Modifier un service</h1>
    <?php if ($erreur): ?><p style="color:red"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <form method="POST">
        <label>Nom du service :</label><br>
        <input type="text" name="nom" value="<?= htmlspecialchars($service['nom']) ?>" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" required><?= htmlspecialchars($service['description']) ?></textarea><br><br>

        <input type="submit" value="Modifier">
        <a href="services_index.php">Annuler</a>
    </form>
</body>
</html>
