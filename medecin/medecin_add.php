
<?php
require_once '../config.php';
require_once '../includes/header.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$specialite = $_POST['specialite'];
$service_id = $_POST['service_id'];
$numero_identification = $_POST['numero_identification'];
$annee_experience = $_POST['annee_experience'];

$stmt = $pdo->prepare("INSERT INTO medecin (nom, prenom, specialite, service_id, numero_identification, annee_experience)
VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $specialite, $service_id, $numero_identification, $annee_experience]);


    header("Location: index.php");
    exit;
}
?>

<h2>Ajouter un patient</h2>

<form method="POST" action="">
  <label>Nom: <input type="text" name="nom" required></label><br>
  <label>Prénom: <input type="text" name="prenom" required></label><br>
  <label>Date de naissance: <input type="date" name="date_naissance" required></label><br>
  <label>Téléphone: <input type="text" name="telephone"></label><br>
  <label>Email: <input type="email" name="email"></label><br>
  <label>Numéro d'identification :
  <input type="text" name="numero_identification" required>
</label><br>
<label>Année d’expérience :
  <input type="number" name="annee_experience" required min="0">
</label><br>



  <!-- Nouveaux champs -->
  <label>Adresse: <input type="text" name="adresse"></label><br>

  <label>Sexe:
    <select name="sexe">
      <option value="Homme">Homme</option>
      <option value="Femme">Femme</option>
    </select>
  </label><br>

  <label>Groupe sanguin: <input type="text" name="groupe_sanguin"></label><br>

  <label>Resultat: <textarea name="resultat"></textarea></label><br>

  <button type="submit">Ajouter</button>
</form>

<?php require_once '../includes/footer.php'; ?>


