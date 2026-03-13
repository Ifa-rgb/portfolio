<?php
/**
 * Admin Dashboard
 */

require_once '../php/config.php';
require_once '../php/functions.php';
require_once '../php/auth.php';
require_once '../php/session.php';

// Check authentication
if(!isAdminLoggedIn()) {
    header('Location: login.php');
    exit();
}

$auth = new Auth();
$currentAdmin = $auth->getCurrentAdmin();

// Get statistics
$db = new Database();

// Total projects
$db->query("SELECT COUNT(*) as count FROM projects");
$totalProjects = $db->single()['count'];

// Total blogs
$db->query("SELECT COUNT(*) as count FROM blogs");
$totalBlogs = $db->single()['count'];

// Total messages
$db->query("SELECT COUNT(*) as count FROM messages");
$totalMessages = $db->single()['count'];

// Unread messages
$db->query("SELECT COUNT(*) as count FROM messages WHERE is_read = 0");
$unreadMessages = $db->single()['count'];

// Recent messages
$db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
$recentMessages = $db->resultSet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - IFA Sanbato</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>IFA Admin</h2>
                <p>Portfolio Dashboard</p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="dashboard.php">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="projects/index.php">
                            <i class="fas fa-code"></i> Projects
                        </a>
                    </li>
                    <li>
                        <a href="blogs/index.php">
                            <i class="fas fa-blog"></i> Blog Posts
                        </a>
                    </li>
                    <li>
                        <a href="messages/index.php">
                            <i class="fas fa-envelope"></i> Messages
                            <?php if($unreadMessages > 0): ?>
                            <span class="badge"><?php echo $unreadMessages; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="settings.php">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                    <li>
                        <a href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <p>Logged in as<br><strong><?php echo $currentAdmin['username']; ?></strong></p>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo $currentAdmin['username']; ?>!</p>
            </header>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #667eea;">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalProjects; ?></h3>
                        <p>Total Projects</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f39c12;">
                        <i class="fas fa-blog"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalBlogs; ?></h3>
                        <p>Blog Posts</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #27ae60;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalMessages; ?></h3>
                        <p>Total Messages</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e74c3c;">
                        <i class="fas fa-envelope-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $unreadMessages; ?></h3>
                        <p>Unread Messages</p>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="charts-grid">
                <div class="chart-card">
                    <h3>Projects by Category</h3>
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>Monthly Visitors</h3>
                    <div class="chart-container">
                        <canvas id="visitorsChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Recent Messages -->
            <div class="recent-section">
                <div class="section-header">
                    <h3>Recent Messages</h3>
                    <a href="messages/index.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="messages-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentMessages as $message): ?>
                            <tr class="<?php echo $message['is_read'] ? '' : 'unread'; ?>">
                                <td><?php echo htmlspecialchars($message['name']); ?></td>
                                <td><?php echo htmlspecialchars($message['email']); ?></td>
                                <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                                <td>
                                    <?php if($message['is_read']): ?>
                                    <span class="status-read">Read</span>
                                    <?php else: ?>
                                    <span class="status-unread">Unread</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="messages/view.php?id=<?php echo $message['id']; ?>" class="btn-icon" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="messages/delete.php?id=<?php echo $message['id']; ?>" class="btn-icon delete" onclick="return confirm('Are you sure?')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(empty($recentMessages)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No messages yet</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="actions-grid">
                    <a href="projects/add.php" class="action-card">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add New Project</span>
                    </a>
                    <a href="blogs/add.php" class="action-card">
                        <i class="fas fa-pen"></i>
                        <span>Write Blog Post</span>
                    </a>
                    <a href="messages/index.php" class="action-card">
                        <i class="fas fa-envelope"></i>
                        <span>Check Messages</span>
                    </a>
                    <a href="../index.php" class="action-card">
                        <i class="fas fa-globe"></i>
                        <span>View Website</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../js/charts.js"></script>
</body>
</html>