
<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

$erreur = '';

// Vérifie si un ID a été passé
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: consultation_index.php');
    exit;
}

$id = $_GET['id'];

// Récupérer les listes
$patients = $pdo->query("SELECT id, nom, prenom FROM patient ORDER BY nom")->fetchAll();
$medecins = $pdo->query("SELECT id, nom FROM medecin ORDER BY nom")->fetchAll();

// Récupère la consultation à modifier
$stmt = $pdo->prepare("SELECT * FROM consultation WHERE id = ?");
$stmt->execute([$id]);
$consultation = $stmt->fetch();

if (!$consultation) {
    header('Location: consultation_index.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $medecin_id = $_POST['medecin_id'] ?? '';
    $date_consultation = $_POST['date_consultation'] ?? '';
    $motif = $_POST['motif'] ?? '';

    if ($patient_id && $medecin_id && $date_consultation && $motif) {
    $stmt = $pdo->prepare("UPDATE consultation SET patient_id = ?, medecin_id = ?, date_consultation = ?, motif = ?, tension = ?, diagnostic = ? WHERE id = ?");
    $stmt->execute([$patient_id, $medecin_id, $date_consultation, $motif, $tension, $diagnostic, $consultation_id]);
        header('Location: consultation_index.php');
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
    <title>Modifier une consultation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Modifier une consultation</h1>

<?php if ($erreur): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label for="patient_id">Patient :</label>
    <select name="patient_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($patients as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $p['id'] == $consultation['patient_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nom']) ?> <?= htmlspecialchars($p['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="medecin_id">Médecin :</label>
    <select name="medecin_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($medecins as $m): ?>
            <option value="<?= $m['id'] ?>" <?= $m['id'] == $consultation['medecin_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="date_consultation">Date :</label>
    <input type="datetime-local" name="date_consultation" value="<?= date('Y-m-d\TH:i', strtotime($consultation['date_consultation'])) ?>" required>

    <label for="motif">Motif :</label>
    <textarea name="motif" rows="4" required><?= htmlspecialchars($consultation['motif']) ?></textarea>

    <label for="tension">Tension artérielle :</label>
    <input type="text" name="tension" id="tension" value="<?= htmlspecialchars($consultation['tension'] ?? '') ?>" required><br>

    <label for="diagnostic">Diagnostic :</label>
    <textarea name="diagnostic" id="diagnostic" rows="4" required><?= htmlspecialchars($consultation['diagnostic'] ?? '') ?></textarea><br>

    <input type="submit" value="Enregistrer les modifications" class="btn btn-edit">
</form>

</body>
</html>

