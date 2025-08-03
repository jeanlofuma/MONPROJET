
<?php
session_start();
require_once '../config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ../admin/dashboard.php');
        exit;
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - TR-HOSPITAL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .login-container {
            max-width: 400px;
            margin: auto;
            padding: 2rem;
            margin-top: 6rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin: 0.5rem 0 0.2rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.6rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 0.7rem;
            background-color: #1d4ed8;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #2563eb;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
        }

        footer.footer {
            margin-top: auto;
            text-align: center;
            padding: 1rem;
            background-color: #f8f9fa;
            font-size: 0.9rem;
            color: #777;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div style="text-align:center; margin-bottom: 1rem;">
    <h2 style="margin-bottom: 0.5rem; font-family: 'Segoe UI', sans-serif; color: #1f2937;">
        ROKIA-HOSPITAL
</div>
    <div style="text-align:center; margin-bottom: 1rem;">
    <img src="../assets/images/logo.png" alt="Logo Clinique" style="width: 120px;">
</div>
    <h1>Connexion</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Nom d'utilisateur :</label>
        <input type="text" name="username" required>

        <label>Mot de passe :</label>
        <input type="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <p style="text-align:center; margin-top:1rem;">
        <a href="register.php">S'inscrire</a>
    </p>
</div>

<footer class="footer">
    © SOCIETE J2L_BUSNESS / ROKIA-HOSPITAL 2025
</footer>

</body>
</html>
