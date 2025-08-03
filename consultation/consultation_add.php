
<?php
require_once '../auth/check_auth.php';
require_once '../includes/navbar.php';
require_once __DIR__ . '/../config.php';

$erreur = '';
$patients = $pdo->query("SELECT id, nom, prenom FROM patient ORDER BY nom")->fetchAll();
$medecins = $pdo->query("SELECT id, nom FROM medecin ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $medecin_id = $_POST['medecin_id'] ?? '';
    $date_consultation = $_POST['date_consultation'] ?? '';
    $motif = $_POST['motif'] ?? '';
    $tension = $_POST['tension'] ?? '';
    $diagnostic = $_POST['diagnostic'] ?? '';

    if ($patient_id && $medecin_id && $date_consultation && $motif && $tension && $diagnostic) {
        $stmt = $pdo->prepare("INSERT INTO consultation (patient_id, medecin_id, date_consultation, motif, tension, diagnostic)
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$patient_id, $medecin_id, $date_consultation, $motif, $tension, $diagnostic]);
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
    <title>Ajouter une consultation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Ajouter une consultation</h1>

<?php if ($erreur): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label for="patient_id">Patient :</label>
    <select name="patient_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($patients as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="medecin_id">Médecin :</label>
    <select name="medecin_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($medecins as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="date_consultation">Date :</label>
    <input type="datetime-local" name="date_consultation" required>

    <label for="motif">Motif :</label>
    <textarea name="motif" rows="4" required></textarea>

    <label for="tension">Tension artérielle :</label>
    <input type="text" name="tension" id="tension" required>

    <label for="diagnostic">Diagnostic :</label>
    <textarea name="diagnostic" id="diagnostic" rows="4" required></textarea>

    <input type="submit" value="Enregistrer" class="btn btn-add">
</form>

</body>
</html>


