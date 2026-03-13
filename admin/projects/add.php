<?php
/**
 * Add New Project
 */

require_once '../../php/config.php';
require_once '../../php/functions.php';
require_once '../../php/session.php';

if(!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $github_link = sanitize($_POST['github_link'] ?? '');
    $demo_link = sanitize($_POST['demo_link'] ?? '');
    $category = sanitize($_POST['category'] ?? 'fullstack');
    $technologies = sanitize($_POST['technologies'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Validate
    $errors = [];
    
    if(empty($title)) {
        $errors[] = 'Title is required';
    }
    
    if(empty($description)) {
        $errors[] = 'Description is required';
    }
    
    if(empty($technologies)) {
        $errors[] = 'Technologies are required';
    }
    
    // Handle image upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], UPLOAD_PATH . 'projects/');
        if($uploadResult['success']) {
            $image = 'projects/' . $uploadResult['filename'];
        } else {
            $errors[] = $uploadResult['error'];
        }
    } else {
        $errors[] = 'Project image is required';
    }
    
    if(empty($errors)) {
        $db = new Database();
        $db->query("INSERT INTO projects (title, description, image, github_link, demo_link, category, technologies, featured) 
                    VALUES (:title, :description, :image, :github_link, :demo_link, :category, :technologies, :featured)");
        
        $db->bind(':title', $title);
        $db->bind(':description', $description);
        $db->bind(':image', $image);
        $db->bind(':github_link', $github_link);
        $db->bind(':demo_link', $demo_link);
        $db->bind(':category', $category);
        $db->bind(':technologies', $technologies);
        $db->bind(':featured', $featured, PDO::PARAM_INT);
        
        if($db->execute()) {
            $success = 'Project added successfully!';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Error adding project';
        }
    } else {
        $error = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content">
            <header class="content-header">
                <h1>Add New Project</h1>
                <a href="index.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Projects
                </a>
            </header>
            
            <div class="content-card">
                <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="title">Project Title *</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="6" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="github_link">GitHub Link</label>
                            <input type="url" id="github_link" name="github_link" value="<?php echo htmlspecialchars($_POST['github_link'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="demo_link">Live Demo Link</label>
                            <input type="url" id="demo_link" name="demo_link" value="<?php echo htmlspecialchars($_POST['demo_link'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="frontend" <?php echo ($_POST['category'] ?? '') == 'frontend' ? 'selected' : ''; ?>>Frontend</option>
                                <option value="backend" <?php echo ($_POST['category'] ?? '') == 'backend' ? 'selected' : ''; ?>>Backend</option>
                                <option value="fullstack" <?php echo ($_POST['category'] ?? 'fullstack') == 'fullstack' ? 'selected' : ''; ?>>Full Stack</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="technologies">Technologies (comma separated) *</label>
                            <input type="text" id="technologies" name="technologies" value="<?php echo htmlspecialchars($_POST['technologies'] ?? ''); ?>" placeholder="HTML, CSS, JavaScript, PHP" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Project Image *</label>
                        <input type="file" id="image" name="image" accept="image/*" required>
                        <small>Recommended size: 1200x630px. Max size: 5MB</small>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="featured" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                            Feature this project on homepage
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Save Project
                        </button>
                        <button type="reset" class="btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
