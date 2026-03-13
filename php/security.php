<?php
/**
 * Security Enhancement Class
 * Handle CSRF protection, rate limiting, and security headers
 */

class Security {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Generate CSRF token
     */
    public function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Rate limiting
     */
    public function checkRateLimit($identifier, $maxAttempts = 5, $timeWindow = 300) {
        $this->cleanupOldAttempts($timeWindow);
        
        $this->db->query("
            SELECT COUNT(*) as attempts 
            FROM rate_limits 
            WHERE identifier = :identifier 
            AND created_at > DATE_SUB(NOW(), INTERVAL :timeWindow SECOND)
        ");
        $this->db->bind(':identifier', $identifier);
        $this->db->bind(':timeWindow', $timeWindow);
        
        $result = $this->db->single();
        $attempts = $result['attempts'] ?? 0;
        
        if ($attempts >= $maxAttempts) {
            return false;
        }
        
        // Log this attempt
        $this->logAttempt($identifier);
        
        return true;
    }
    
    /**
     * Log rate limit attempt
     */
    private function logAttempt($identifier) {
        $this->db->query("
            INSERT INTO rate_limits (identifier, ip_address, user_agent, created_at) 
            VALUES (:identifier, :ip, :user_agent, NOW())
        ");
        $this->db->bind(':identifier', $identifier);
        $this->db->bind(':ip', $this->getClientIP());
        $this->db->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
        
        return $this->db->execute();
    }
    
    /**
     * Clean up old rate limit attempts
     */
    private function cleanupOldAttempts($timeWindow) {
        $this->db->query("
            DELETE FROM rate_limits 
            WHERE created_at < DATE_SUB(NOW(), INTERVAL :timeWindow SECOND)
        ");
        $this->db->bind(':timeWindow', $timeWindow);
        
        return $this->db->execute();
    }
    
    /**
     * Set security headers
     */
    public function setSecurityHeaders() {
        // Prevent XSS attacks
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        
        // Strict Transport Security (HTTPS only)
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        
        // Content Security Policy
        $csp = "default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://www.google.com https://www.gstatic.com; " .
               "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; " .
               "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; " .
               "img-src 'self' data: https:; " .
               "connect-src 'self' https:; " .
               "frame-src https://www.google.com;";
        
        header("Content-Security-Policy: $csp");
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Feature Policy
        header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    }
    
    /**
     * Sanitize input data
     */
    public function sanitizeInput($input, $type = 'string') {
        switch ($type) {
            case 'email':
                return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
                
            case 'url':
                return filter_var(trim($input), FILTER_SANITIZE_URL);
                
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
                
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                
            case 'html':
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
                
            case 'string':
            default:
                return htmlspecialchars(trim(strip_tags($input)), ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * Validate input data
     */
    public function validateInput($input, $type, $options = []) {
        switch ($type) {
            case 'email':
                return filter_var($input, FILTER_VALIDATE_EMAIL) !== false;
                
            case 'url':
                return filter_var($input, FILTER_VALIDATE_URL) !== false;
                
            case 'int':
                $min = $options['min'] ?? null;
                $max = $options['max'] ?? null;
                $flags = 0;
                
                if ($min !== null || $max !== null) {
                    $flags = FILTER_FLAG_ALLOW_RANGE;
                    $options = ['min_range' => $min, 'max_range' => $max];
                }
                
                return filter_var($input, FILTER_VALIDATE_INT, ['flags' => $flags, 'options' => $options]) !== false;
                
            case 'length':
                $min = $options['min'] ?? 0;
                $max = $options['max'] ?? PHP_INT_MAX;
                $length = strlen($input);
                
                return $length >= $min && $length <= $max;
                
            case 'regex':
                return isset($options['pattern']) && preg_match($options['pattern'], $input);
                
            default:
                return true;
        }
    }
    
    /**
     * Hash password securely
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Generate secure random token
     */
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Log security events
     */
    public function logSecurityEvent($event, $details = [], $severity = 'info') {
        $logData = [
            'event' => $event,
            'details' => $details,
            'severity' => $severity,
            'ip_address' => $this->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        $this->db->query("
            INSERT INTO security_logs (event, details, severity, ip_address, user_agent, created_at) 
            VALUES (:event, :details, :severity, :ip, :user_agent, NOW())
        ");
        $this->db->bind(':event', $event);
        $this->db->bind(':details', json_encode($details));
        $this->db->bind(':severity', $severity);
        $this->db->bind(':ip', $logData['ip_address']);
        $this->db->bind(':user_agent', $logData['user_agent']);
        
        return $this->db->execute();
    }
    
    /**
     * Get client IP address
     */
    private function getClientIP() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Check if IP is blocked
     */
    public function isIPBlocked($ip = null) {
        $ip = $ip ?: $this->getClientIP();
        
        $this->db->query("
            SELECT id FROM blocked_ips 
            WHERE ip_address = :ip 
            AND (expires_at IS NULL OR expires_at > NOW())
        ");
        $this->db->bind(':ip', $ip);
        
        return $this->db->single() !== false;
    }
    
    /**
     * Block IP address
     */
    public function blockIP($ip, $reason = '', $duration = null) {
        $expiresAt = $duration ? date('Y-m-d H:i:s', time() + $duration) : null;
        
        $this->db->query("
            INSERT INTO blocked_ips (ip_address, reason, expires_at, created_at) 
            VALUES (:ip, :reason, :expires_at, NOW())
            ON DUPLICATE KEY UPDATE 
            reason = :reason, expires_at = :expires_at, updated_at = NOW()
        ");
        $this->db->bind(':ip', $ip);
        $this->db->bind(':reason', $reason);
        $this->db->bind(':expires_at', $expiresAt);
        
        return $this->db->execute();
    }
}
?>