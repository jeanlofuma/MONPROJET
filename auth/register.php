
<?php
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = "admin";

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $email, $password, $role])) {
        echo "Admin créé avec succès. <a href='login.php'>Se connecter</a>";
        exit;
    } else {
        echo "Erreur lors de la création.";
    }
}
?>

<h2>Créer un utilisateur admin</h2>
<form method="POST">
    Nom d'utilisateur: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Mot de passe: <input type="password" name="password" required><br>
    <input type="submit" value="Créer l'admin">
</form>
