
<?php
require_once '../includes/header.php';
require_once __DIR__ . '/../config.php';
?>

<?php
require_once '../auth/check_auth.php';
require_once '../auth/role_check.php';
require_role(['medecin']);
?>
<h2>Bienvenue, Médecin</h2>
<a href="/auth/logout.php">Se déconnecter</a>
