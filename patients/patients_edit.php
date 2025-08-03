
<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once '../config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: patient_index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM patient WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    echo "Patient introuvable.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE patient SET nom = ?, prenom = ?, date_naissance = ?, telephone = ?, email = ? WHERE id = ?");
    $stmt->execute([$nom, $prenom, $date_naissance, $telephone, $email, $id]);
    header("Location: patient_index.php");
    exit;
}
?>

<h2>Modifier un patient</h2>
<form method="post">
    <input type="text" name="nom" value="<?= htmlspecialchars($patient['nom']) ?>" required><br>
    <input type="text" name="prenom" value="<?= htmlspecialchars($patient['prenom']) ?>" required><br>
    <input type="date" name="date_naissance" value="<?= htmlspecialchars($patient['date_naissance']) ?>" required><br>
    <input type="text" name="telephone" value="<?= htmlspecialchars($patient['telephone']) ?>" required><br>
    <input type="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>" required><br>
    <button type="submit">Enregistrer</button>
</form>
<a href="patient_index.php">← Retour</a>

<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once '../config.php';

// Initialiser les variables
$erreur = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: patient_index.php');
    exit;
}

// Récupérer les infos du patient
$stmt = $pdo->prepare('SELECT * FROM patient WHERE id = ?');
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    die("Patient introuvable.");
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom && $prenom && $date_naissance && $telephone && $email) {
        $stmt = $pdo->prepare('UPDATE patient SET nom=?, prenom=?, date_naissance=?, telephone=?, email=? WHERE id=?');
        $stmt->execute([$nom, $prenom, $date_naissance, $telephone, $email, $id]);
        header('Location: patient_index.php');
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
    <title>Modifier un patient</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 2em auto; }
        form { background: #f9f9f9; padding: 1.5em; border-radius: 5px; box-shadow: 0 0 5px #ccc; }
        label { display: block; margin-top: 1em; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="date"] {
            width: 100%; padding: 0.5em; margin-top: 0.3em; border: 1px solid #ccc; border-radius: 3px;
        }
        input[type="submit"] {
            margin-top: 1.5em; background: #007bff; color: white; border: none; padding: 0.7em 1.5em;
            cursor: pointer; border-radius: 3px; font-size: 1em;
        }
        .error { color: red; margin-top: 1em; }
    </style>
</head>
<link rel="stylesheet" href="../css/style.css">

<body>

<h1>Modifier un patient</h1>

<?php if (!empty($erreur)): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($patient['nom']) ?>" required>

    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($patient['prenom']) ?>" required>

    <label for="date_naissance">Date de naissance :</label>
    <input type="date" id="date_naissance" name="date_naissance" value="<?= htmlspecialchars($patient['date_naissance']) ?>" required>

    <label for="telephone">Téléphone :</label>
    <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($patient['telephone']) ?>" required>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>" required>

    <input type="submit" value="Mettre à jour">
</form>

</body>
</html>
