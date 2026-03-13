<?php
/**
 * Helper Functions
 * IFA Sanbato Portfolio Platform
 */

require_once 'database.php';

/**
 * Sanitize input data
 */
function sanitize($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get all projects
 */
function getProjects($category = null) {
    $db = new Database();
    
    if($category && $category != 'all') {
        $db->query("SELECT * FROM projects WHERE category = :category ORDER BY featured DESC, created_at DESC");
        $db->bind(':category', $category);
    } else {
        $db->query("SELECT * FROM projects ORDER BY featured DESC, created_at DESC");
    }
    
    return $db->resultSet();
}

/**
 * Get single project
 */
function getProject($id) {
    $db = new Database();
    $db->query("SELECT * FROM projects WHERE id = :id");
    $db->bind(':id', $id);
    return $db->single();
}

/**
 * Get all blog posts with pagination
 */
function getBlogPosts($page = 1, $perPage = 6) {
    $db = new Database();
    $offset = ($page - 1) * $perPage;
    
    $db->query("SELECT * FROM blogs WHERE published = 1 ORDER BY created_at DESC LIMIT :offset, :perPage");
    $db->bind(':offset', $offset, PDO::PARAM_INT);
    $db->bind(':perPage', $perPage, PDO::PARAM_INT);
    
    return $db->resultSet();
}

/**
 * Get single blog post by slug
 */
function getBlogPost($slug) {
    $db = new Database();
    $db->query("SELECT * FROM blogs WHERE slug = :slug AND published = 1");
    $db->bind(':slug', $slug);
    return $db->single();
}

/**
 * Get featured blog posts
 */
function getFeaturedPosts($limit = 3) {
    $db = new Database();
    $db->query("SELECT * FROM blogs WHERE published = 1 ORDER BY views DESC, created_at DESC LIMIT :limit");
    $db->bind(':limit', $limit, PDO::PARAM_INT);
    return $db->resultSet();
}

/**
 * Search blog posts
 */
function searchBlogPosts($query) {
    $db = new Database();
    $searchTerm = "%{$query}%";
    
    $db->query("SELECT * FROM blogs WHERE published = 1 AND (title LIKE :query OR content LIKE :query OR excerpt LIKE :query) ORDER BY created_at DESC");
    $db->bind(':query', $searchTerm);
    
    return $db->resultSet();
}

/**
 * Get all skills
 */
function getSkills($category = null) {
    $db = new Database();
    
    if($category) {
        $db->query("SELECT * FROM skills WHERE category = :category ORDER BY display_order ASC");
        $db->bind(':category', $category);
    } else {
        $db->query("SELECT * FROM skills ORDER BY display_order ASC");
    }
    
    return $db->resultSet();
}

/**
 * Get site settings
 */
function getSetting($key) {
    $db = new Database();
    $db->query("SELECT setting_value FROM site_settings WHERE setting_key = :key");
    $db->bind(':key', $key);
    $result = $db->single();
    
    return $result ? $result['setting_value'] : null;
}

/**
 * Save contact message
 */
function saveMessage($data) {
    $db = new Database();
    
    $db->query("INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
    $db->bind(':name', $data['name']);
    $db->bind(':email', $data['email']);
    $db->bind(':subject', $data['subject']);
    $db->bind(':message', $data['message']);
    
    return $db->execute();
}

/**
 * Get unread messages count
 */
function getUnreadMessagesCount() {
    $db = new Database();
    $db->query("SELECT COUNT(*) as count FROM messages WHERE is_read = 0");
    $result = $db->single();
    return $result['count'];
}

/**
 * Format date
 */
function formatDate($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if(strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    return $text . '...';
}

/**
 * Generate slug from string
 */
function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Upload image with validation
 */
function uploadImage($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    $fileName = time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    $check = getimagesize($file['tmp_name']);
    if($check === false) {
        return ['success' => false, 'error' => 'File is not an image.'];
    }
    
    // Check file size (max 5MB)
    if($file['size'] > 5000000) {
        return ['success' => false, 'error' => 'File is too large. Max 5MB.'];
    }
    
    // Allow certain file formats
    if(!in_array($imageFileType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Only JPG, JPEG, PNG, GIF & WEBP files are allowed.'];
    }
    
    // Upload file
    if(move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $fileName];
    } else {
        return ['success' => false, 'error' => 'Error uploading file.'];
    }
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    session_start();
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Redirect with message
 */
function redirect($url, $message = null, $type = 'success') {
    if($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header('Location: ' . $url);
    exit();
}

/**
 * Display flash message
 */
function displayFlashMessage() {
    if(isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
    return '';
}
?>
