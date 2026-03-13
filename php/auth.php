<?php
/**
 * Authentication Class
 */

require_once 'database.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Admin login
     */
    public function login($username, $password) {
        $this->db->query("SELECT * FROM admins WHERE username = :username");
        $this->db->bind(':username', $username);
        
        $admin = $this->db->single();
        
        if($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['last_activity'] = time();
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Admin logout
     */
    public function logout() {
        $_SESSION = array();
        
        if(ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        
        session_destroy();
        return true;
    }
    
    /**
     * Check if logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['admin_id']);
    }
    
    /**
     * Get current admin
     */
    public function getCurrentAdmin() {
        if($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'email' => $_SESSION['admin_email'] ?? null
            ];
        }
        return null;
    }
    
    /**
     * Change password
     */
    public function changePassword($adminId, $oldPassword, $newPassword) {
        $this->db->query("SELECT password FROM admins WHERE id = :id");
        $this->db->bind(':id', $adminId);
        
        $admin = $this->db->single();
        
        if($admin && password_verify($oldPassword, $admin['password'])) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $this->db->query("UPDATE admins SET password = :password WHERE id = :id");
            $this->db->bind(':password', $hashedPassword);
            $this->db->bind(':id', $adminId);
            
            return $this->db->execute();
        }
        
        return false;
    }
    
    /**
     * Hash password (for initial setup)
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}
?>