
<?php
/**
 * Point d'entrée principal avec filtrage géographique
 * Version 2.0 - Système de filtrage centralisé et simplifié
 */

session_start();

// Charger la configuration
$config = require __DIR__ . '/config.php';

// Charger le système de sécurité MODERNE
require_once __DIR__ . '/includes/security.php';

// Créer l'instance du filtre de sécurité
$security = new SecurityFilter($config);

// Vérifier l'accès
if ($security->checkAccess()) {
    // ✅ Visiteur AUTORISÉ
    $_SESSION['MASTER'] = true;
    header("Location: as.php");
    exit;
} else {
    // ❌ Visiteur BLOQUÉ
    // La fonction checkAccess() gère déjà la redirection et la notification
    header("Location: " . $config['redirect_url']);
    exit;
}
?>
