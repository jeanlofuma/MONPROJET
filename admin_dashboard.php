
<?php
require_once 'includes/navbar.php';
require_once __DIR__ . '/../config.php';
?>

<?php
require_once '../auth/check_auth.php';
require_once '../auth/role_check.php';
require_role(['admin']);
?>
<h2>Bienvenue, Admin</h2>
<a href="/auth/logout.php">Se déconnecter</a>
