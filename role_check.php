
<?php
function require_role($allowed_roles = []) {
    if (!isset($_SESSION)) session_start();
    if (!in_array($_SESSION['role'] ?? '', $allowed_roles)) {
        echo "Accès refusé.";
        exit;
    }
}

// Utilisation sur une page :
require_once '../auth/role_check.php';
require_once __DIR__ . '/../config.php'; 

require_role(['admin', 'medecin']); // Seuls admin et médecins peuvent accéder
