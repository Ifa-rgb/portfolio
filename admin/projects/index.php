<?php
/**
 * Manage Projects
 */

require_once '../../php/config.php';
require_once '../../php/functions.php';
require_once '../../php/session.php';

if(!isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$db->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $db->resultSet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content">
            <header class="content-header">
                <h1>Manage Projects</h1>
                <a href="add.php" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Project
                </a>
            </header>
            
            <div class="content-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Technologies</th>
                            <th>Featured</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($projects as $project): ?>
                        <tr>
                            <td><?php echo $project['id']; ?></td>
                            <td>
                                <img src="../../images/<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                            </td>
                            <td><?php echo htmlspecialchars($project['title']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $project['category']; ?>">
                                    <?php echo ucfirst($project['category']); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                $techs = explode(',', $project['technologies']);
                                foreach(array_slice($techs, 0, 2) as $tech): 
                                ?>
                                <span class="tech-tag"><?php echo trim($tech); ?></span>
                                <?php endforeach; ?>
                                <?php if(count($techs) > 2): ?>
                                <span class="tech-tag">+<?php echo count($techs) - 2; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($project['featured']): ?>
                                <span class="status-active">Featured</span>
                                <?php else: ?>
                                <span class="status-inactive">No</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?php echo $project['id']; ?>" class="btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $project['id']; ?>" class="btn-icon delete" onclick="return confirm('Are you sure you want to delete this project?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <a href="../../projects.php" target="_blank" class="btn-icon" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($projects)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No projects found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
