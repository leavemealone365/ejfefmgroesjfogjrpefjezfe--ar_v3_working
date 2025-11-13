
<?php
/**
 * Configuration Ultra-Simple du Filtrage
 * 
 * Instructions :
 * 1. Ajoutez vos tokens Telegram
 * 2. Modifiez les pays autorisés si besoin
 * 3. Changez l'URL de redirection si nécessaire
 */

return [
    // ========================================
    // NOTIFICATIONS TELEGRAM
    // ========================================
    'bot_token' => '8059.........',
    'chat_id' => '-508...........',
    'rezbotToken' => '8059.......',
    'rezchatId' => '-500.........',
    
    // ========================================
    // FILTRAGE PAR PAYS
    // ========================================
    // Codes ISO des pays autorisés (2 lettres)
    // Exemples : FR, BE, IT, ES, DE, GB, CH, LU, NL, PT
    'allowed_countries' => ['FR'],
    
    // ========================================
    // REDIRECTION
    // ========================================
    // URL vers laquelle les visiteurs bloqués seront redirigés
    'redirect_url' => 'https://www.lefigaro.fr',
    
    // ========================================
    // IP WHITELIST (optionnel)
    // ========================================
    // Ajoutez ici les IPs qui ne doivent JAMAIS être bloquées
    // Exemple : votre IP, IP de votre bureau, etc.
    'ip_whitelist' => [
        '', // IP de test
        // '192.168.1.1', // Ajoutez d'autres IPs ici
    ],
];
