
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

// Traitement du formulaire
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);

    if (!empty($nom)) {
        $stmt = $mysqli->prepare("INSERT INTO services (nom) VALUES (?)");
        $stmt->bind_param("s", $nom);

        if ($stmt->execute()) {
            $message = "✅ Service ajouté avec succès.";
        } else {
            $message = "❌ Erreur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "❌ Veuillez entrer le nom du service.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Service</title>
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
    <h2>➕ Ajouter un nouveau service</h2>

    <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="nom">Nom du service :</label>
        <input type="text" name="nom" id="nom" required>

        <input type="submit" value="Ajouter">
    </form>

    <p><a href="services_index.php">← Retour à la liste des services</a></p>
</body>
</html>

// formulaire pour ajouter un service
<?php
require_once '../auth/check_auth.php';
require_once '../config.php';

$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];

    if ($nom && $description) {
        $stmt = $pdo->prepare("INSERT INTO services (nom, description) VALUES (?, ?)");
        $stmt->execute([$nom, $description]);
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
    <title>Ajouter un service</title>
</head>
<body>
    <h1>Ajouter un service</h1>
    <?php if ($erreur): ?><p style="color:red"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <form method="POST">
        <label>Nom du service :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" required></textarea><br><br>

        <input type="submit" value="Ajouter">
        <a href="services_index.php">Annuler</a>
    </form>
</body>
</html>
