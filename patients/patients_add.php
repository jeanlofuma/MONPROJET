
<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';


$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom && $prenom && $date_naissance && $telephone && $email) {
        $stmt = $pdo->prepare('INSERT INTO patients (nom, prenom, date_naissance, telephone, email) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nom, $prenom, $date_naissance, $telephone, $email]);
        header('Location: patient_index.php');
        exit;
    } else {
        $erreur = "Tous les champs sont obligatoires.";
    }
}
$photoName = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photoTmp = $_FILES['photo']['tmp_name'];
        $photoName = uniqid() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($photoTmp, '../uploads/' . $photoName);
    }
    <?php if (!empty($patient['photo'])): ?>
    <img src="../uploads/<?= htmlspecialchars($patient['photo']) ?>" alt="Photo du patient" style="max-width: 150px; border-radius: 8px;">
<?php else: ?>
    <p>Pas de photo disponible.</p>
<?php endif;

    $stmt = $pdo->prepare("INSERT INTO patients (nom, prenom, date_naissance, telephone, email, adresse, sexe, groupe_sanguin, antecedents, photo)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $date_naissance, $telephone, $email, $adresse, $sexe, $groupe_sanguin, $antecedents, $photoName]);

    header('Location: index.php');
    exit;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un patient</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 2em auto; }
        form { background: #f9f9f9; padding: 1.5em; border-radius: 5px; box-shadow: 0 0 5px #ccc; }
        label { display: block; margin-top: 1em; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="date"] {
            width: 100%; padding: 0.5em; margin-top: 0.3em; border: 1px solid #ccc; border-radius: 3px;
        }
        input[type="submit"] {
            margin-top: 1.5em; background: #28a745; color: white; border: none; padding: 0.7em 1.5em;
            cursor: pointer; border-radius: 3px; font-size: 1em;
        }
        .error { color: red; margin-top: 1em; }
    </style>
</head>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un patient</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<h1>Ajouter un patient</h1>
<?php if (!empty($erreur)): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required>

    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" required>

    <label for="date_naissance">Date de naissance :</label>
    <input type="date" id="date_naissance" name="date_naissance" required>

    <label for="telephone">Téléphone :</label>
    <input type="text" id="telephone" name="telephone" required>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

    <input type="submit" value="Ajouter">
    <label>Photo du patient:
  <input type="file" name="photo">
</label><br>
</form>

</body>
</html>
