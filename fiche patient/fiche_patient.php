<?php
require_once '../config.php';
require_once '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "Aucun patient sélectionné.";
    exit;
}

// Récupérer les infos du patient
$stmt = $pdo->prepare("SELECT * FROM patient WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    echo "Patient non trouvé.";
    exit;
}

// Récupérer les consultations du patient
$consultations = $pdo->prepare("SELECT * FROM consultation WHERE patient_id = ?");
$consultations->execute([$id]);
?>
<h2>Fiche du Patient</h2>
<div class="patient-photo-wrapper">
    <?php if (!empty($patient['photo'])): ?>
        <a href="../uploads/<?= htmlspecialchars($patient['photo']) ?>" target="_blank">
    <img src="../uploads/<?= htmlspecialchars($patient['photo']) ?>" alt="Photo du patient" class="patient-photo">
</a>
    <?php else: ?>
        <p class="no-photo">Pas de photo disponible.</p>
    <?php endif; ?>
</div>
<?php if (!empty($patient['photo'])): ?>
    <img src="../uploads/<?= htmlspecialchars($patient['photo']) ?>" alt="Photo du patient" class="patient-photo">
<?php else: ?>
    <p style="text-align:center; color:#888;">Pas de photo disponible.</p>
<?php endif; ?>
<p><strong>Nom :</strong> <?= htmlspecialchars($patient['nom']) ?></p>
<p><strong>Prénom :</strong> <?= htmlspecialchars($patient['prenom']) ?></p>
<p><strong>Date de naissance :</strong> <?= $patient['date_naissance'] ?></p>
<p><strong>Sexe :</strong> <?= $patient['sexe'] ?? 'Non renseigné' ?></p>
<p><strong>Téléphone :</strong> <?= $patient['telephone'] ?></p>
<p><strong>Email :</strong> <?= $patient['email'] ?></p>
<p><strong>Adresse :</strong> <?= $patient['adresse'] ?? 'Non renseignée' ?></p>
<p><strong>Antécédents :</strong> <?= nl2br($patient['antecedents'] ?? 'Aucun') ?></p>

<h3>Consultations</h3>
<ul>
<?php foreach ($consultations as $consultation): ?>
  <li><?= $consultation['date_consultation'] ?> - <?= htmlspecialchars($consultation['motif']) ?></li>
<?php endforeach; ?>
</ul>

<a href="index.php">⬅️ Retour à la liste</a>
<?php require_once '../includes/footer.php'; ?>
<button onclick="window.print()" class="btn-imprimer">🖨️ Imprimer</button>
<a href="../admin/dashboard.php" class="btn-retour">🏠 Retour au tableau de bord</a>