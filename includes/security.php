
<?php
/**
 * Système de Filtrage Ultra-Simple
 * 
 * Fonctions :
 * - Bloquer TOUS les bots (User-Agent)
 * - Filtrage par pays (géolocalisation)
 * - Redirection des visiteurs non autorisés
 */

class SecurityFilter {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
    }
    
    /**
     * Vérifie si le visiteur est autorisé
     * Bloque les bots et les pays non autorisés
     */
    public function checkAccess() {
        $visitorIP = $this->getVisitorIP();
        
        // 1. Vérifier si l'IP est en whitelist
        if (in_array($visitorIP, $this->config['ip_whitelist'])) {
            return true;
        }
        
        // 2. Bloquer TOUS les bots
        if ($this->isBot()) {
            $this->blockVisitor('Bot détecté');
            return false;
        }
        
        // 3. Vérifier le pays
        $country = $this->getCountry($visitorIP);
        if (!in_array($country, $this->config['allowed_countries'])) {
            $this->blockVisitor("Pays non autorisé: $country");
            return false;
        }
        
        return true;
    }
    
    /**
     * Récupère l'IP du visiteur
     */
    private function getVisitorIP() {
        $ip_keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
        
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Détecte si le visiteur est un bot
     * Bloque TOUS les bots sans exception
     */
    private function isBot() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        // Liste de mots-clés qui indiquent un bot
        $botKeywords = [
            'bot', 'crawl', 'spider', 'scrape', 'fetch', 'scan',
            'google', 'bing', 'yahoo', 'baidu', 'yandex', 'duckduck',
            'facebook', 'twitter', 'linkedin', 'pinterest',
            'curl', 'wget', 'python', 'java', 'perl', 'ruby',
            'http', 'api', 'client', 'library', 'request'
        ];
        
        $userAgentLower = strtolower($userAgent);
        
        foreach ($botKeywords as $keyword) {
            if (strpos($userAgentLower, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Récupère le pays du visiteur via géolocalisation IP
     */
    private function getCountry($ip) {
        // Service de géolocalisation gratuit
        $url = "http://ip-api.com/json/{$ip}?fields=countryCode";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response) {
            $data = json_decode($response, true);
            if (isset($data['countryCode'])) {
                return $data['countryCode'];
            }
        }
        
        return 'XX'; // Pays inconnu
    }
    
    /**
     * Bloque le visiteur et le redirige
     */
    private function blockVisitor($reason) {
        // Notification Telegram
        $this->sendTelegramNotification($reason);
        
        // Redirection
        header('Location: ' . $this->config['redirect_url']);
        exit;
    }
    
    /**
     * Envoie une notification Telegram
     */
    private function sendTelegramNotification($reason) {
        $visitorIP = $this->getVisitorIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        
        $message = "🚫 *Visiteur Bloqué*\n\n";
        $message .= "**Raison:** $reason\n";
        $message .= "**IP:** $visitorIP\n";
        $message .= "**User-Agent:** $userAgent\n";
        $message .= "**URL:** $requestUri\n";
        $message .= "**Date:** " . date('Y-m-d H:i:s');
        
        // Envoi via bot principal
        $this->sendToTelegram(
            $this->config['bot_token'],
            $this->config['chat_id'],
            $message
        );
    }
    
    /**
     * Fonction d'envoi Telegram
     */
    private function sendToTelegram($token, $chatId, $message) {
        if (empty($token) || empty($chatId)) {
            return;
        }
        
        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        $data = [
            'chat_id' => $chatId,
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
}

/**
 * Fonction d'initialisation du filtrage
 * À appeler au début de chaque page à protéger
 */
function initSecurity() {
    $config = require __DIR__ . '/../config.php';
    $security = new SecurityFilter($config);
    $security->checkAccess();
}
