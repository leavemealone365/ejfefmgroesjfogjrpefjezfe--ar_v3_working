
<?php
/**
 * Point d'entrée principal du site - index.php
 * Version 3.0 - Système de filtrage moderne et sécurisé
 * 
 * Ce fichier :
 * 1. Charge le système de sécurité moderne (includes/security.php)
 * 2. Applique le filtrage géographique et anti-bot
 * 3. Redirige les visiteurs autorisés vers le site principal (as.php)
 */

// Démarrer la session
session_start();

// Charger la configuration
$config = require __DIR__ . '/config.php';

// Charger le système de sécurité MODERNE
require_once __DIR__ . '/includes/security.php';

// Créer l'instance du filtre de sécurité
$security = new SecurityFilter($config);

// Récupérer l'IP du visiteur pour les notifications
$visitorIP = $_SERVER['HTTP_CF_CONNECTING_IP'] 
    ?? $_SERVER['HTTP_X_FORWARDED_FOR'] 
    ?? $_SERVER['HTTP_X_REAL_IP'] 
    ?? $_SERVER['REMOTE_ADDR'] 
    ?? '0.0.0.0';

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

// Vérifier l'accès
if ($security->checkAccess()) {
    // ✅ Visiteur AUTORISÉ
    
    // Créer la session MASTER
    $_SESSION['MASTER'] = true;
    
    // Envoyer notification de succès à Telegram
    $message = "✅ *Visiteur Autorisé*\n\n";
    $message .= "**IP:** $visitorIP\n";
    $message .= "**User-Agent:** $userAgent\n";
    $message .= "**URL:** $requestUri\n";
    $message .= "**Date:** " . date('Y-m-d H:i:s');
    
    // Envoi notification (optionnel)
    if (!empty($config['bot_token']) && !empty($config['chat_id'])) {
        $url = "https://api.telegram.org/bot{$config['bot_token']}/sendMessage";
        $data = [
            'chat_id' => $config['chat_id'],
            'text' => $message,
            'parse_mode' => 'Markdown'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_exec($ch);
        curl_close($ch);
    }
    
    // Rediriger vers le captcha (as.php)
    header("Location: as.php");
    exit;
} else {
    // ❌ Visiteur BLOQUÉ
    // La fonction checkAccess() gère déjà la redirection et la notification
    // Ce code ne devrait jamais être atteint, mais on le garde par sécurité
    header("Location: " . $config['redirect_url']);
    exit;
}
?>
