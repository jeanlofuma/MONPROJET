
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /monprojet/auth/login.php'); // 👍 avec /monprojet
    exit;
}
?>
