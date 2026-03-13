<?php
/**
 * Analytics Tracking Class
 * Track page views, visitor stats, and user engagement
 */

class Analytics {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Track page view
     */
    public function trackPageView($page, $userAgent = null, $ip = null) {
        $userAgent = $userAgent ?? $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ip = $ip ?? $this->getClientIP();
        
        $this->db->query("INSERT INTO page_views (page, ip_address, user_agent, visited_at) VALUES (:page, :ip, :user_agent, NOW())");
        $this->db->bind(':page', $page);
        $this->db->bind(':ip', $ip);
        $this->db->bind(':user_agent', $userAgent);
        
        return $this->db->execute();
    }
    
    /**
     * Get visitor statistics
     */
    public function getVisitorStats($days = 30) {
        $this->db->query("
            SELECT 
                DATE(visited_at) as date,
                COUNT(DISTINCT ip_address) as unique_visitors,
                COUNT(*) as page_views
            FROM page_views 
            WHERE visited_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
            GROUP BY DATE(visited_at)
            ORDER BY date DESC
        ");
        $this->db->bind(':days', $days);
        
        return $this->db->resultSet();
    }
    
    /**
     * Get most popular pages
     */
    public function getPopularPages($limit = 10) {
        $this->db->query("
            SELECT page, COUNT(*) as views 
            FROM page_views 
            WHERE visited_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY page 
            ORDER BY views DESC 
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        
        return $this->db->resultSet();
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
}
?>