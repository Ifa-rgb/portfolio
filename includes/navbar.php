<?php
/**
 * Navigation Bar Component
 */

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Sticky Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <span class="logo-text">IFA</span>
            <span class="logo-dot">.</span>
        </a>
        
        <div class="nav-menu" id="navMenu">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
                        <span class="nav-label">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link <?php echo $currentPage == 'about.php' ? 'active' : ''; ?>">
                        <span class="nav-label">About</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="projects.php" class="nav-link <?php echo $currentPage == 'projects.php' ? 'active' : ''; ?>">
                        <span class="nav-label">Projects</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blog.php" class="nav-link <?php echo $currentPage == 'blog.php' ? 'active' : ''; ?>">
                        <span class="nav-label">Blog</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link <?php echo $currentPage == 'contact.php' ? 'active' : ''; ?>">
                        <span class="nav-label">Contact</span>
                    </a>
                </li>
            </ul>
            
            <div class="nav-actions">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                    <i class="fas fa-sun"></i>
                </button>
                
                <a href="contact.php" class="nav-cta">
                    <span>Let's Talk</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        
        <div class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
