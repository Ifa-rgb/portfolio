<?php
/**
 * Home Page - IFA Sanbato Portfolio
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$pageTitle = 'IFA Sanbato - Software Engineering Student & Full Stack Developer';
include 'includes/header.php';

// Get featured projects
$db = new Database();
$db->query("SELECT * FROM projects WHERE featured = 1 ORDER BY created_at DESC LIMIT 3");
$featuredProjects = $db->resultSet();

// Get latest blog posts
$latestPosts = getFeaturedPosts(3);
?>

<!-- Hero Section - Apple Style -->
<section class="hero">
    <div class="hero-background">
        <div class="gradient-orb"></div>
        <div class="gradient-orb-2"></div>
    </div>
    
    <div class="hero-container">
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
            <div class="hero-badge">
                <span class="badge-pulse"></span>
                Available for opportunities
            </div>
            
            <h1 class="hero-title">
                <span class="greeting">Hi, I'm</span>
                <span class="name">IFA Sanbato</span>
            </h1>
            
            <div class="hero-subtitle">
                <span class="static-text">I'm a</span>
                <span class="typed-text" id="typed"></span>
            </div>
            
            <p class="hero-description">
                Software Engineering student passionate about building elegant, 
                high-performance web applications with modern technologies.
            </p>
            
            <div class="hero-actions">
                <a href="projects.php" class="btn btn-primary">
                    View Projects
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="downloads/IFA_Sanbato_CV.pdf" class="btn btn-outline" download>
                    Download CV
                    <i class="fas fa-download"></i>
                </a>
                <a href="contact.php" class="btn btn-text">
                    Contact Me
                </a>
            </div>
            
            <div class="hero-social">
                <a href="<?php echo getSetting('github_url'); ?>" target="_blank" class="social-icon" aria-label="GitHub">
                    <i class="fab fa-github"></i>
                </a>
                <a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank" class="social-icon" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="<?php echo getSetting('telegram_url'); ?>" target="_blank" class="social-icon" aria-label="Telegram">
                    <i class="fab fa-telegram-plane"></i>
                </a>
                <a href="mailto:<?php echo getSetting('email'); ?>" class="social-icon" aria-label="Email">
                    <i class="far fa-envelope"></i>
                </a>
            </div>
        </div>
        
        <div class="hero-image" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
            <div class="image-wrapper">
                <div class="image-glow"></div>
                <img src="images/profile/ifa-sanbato.jpg" alt="IFA Sanbato" class="profile-image" loading="lazy">
            </div>
            
            <div class="floating-card card-1">
                <i class="fas fa-code"></i>
                <span>Full Stack</span>
            </div>
            <div class="floating-card card-2">
                <i class="fas fa-graduation-cap"></i>
                <span>Student</span>
            </div>
            <div class="floating-card card-3">
                <i class="fas fa-map-marker-alt"></i>
                <span>Ethiopia</span>
            </div>
        </div>
    </div>
    
    <div class="hero-scroll-indicator">
        <a href="#about" class="scroll-link">
            <span>Scroll to explore</span>
            <i class="fas fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">Get to know me</span>
            <h2 class="section-title">About <span>Me</span></h2>
        </div>
        
        <div class="about-grid">
            <div class="about-content" data-aos="fade-right">
                <h3>Software Engineering Student based in Ethiopia</h3>
                
                <p class="about-text">
                    I'm IFA Sanbato, a passionate Software Engineering student with a strong focus on full-stack web development. 
                    My journey in technology started 3 years ago, and since then, I've been dedicated to creating elegant, 
                    efficient, and user-friendly digital solutions.
                </p>
                
                <p class="about-text">
                    Currently pursuing my degree in Software Engineering, I combine academic knowledge with practical 
                    experience to build real-world applications. I believe in clean code, continuous learning, and 
                    the power of technology to solve meaningful problems.
                </p>
                
                <div class="about-info">
                    <div class="info-item">
                        <span class="info-label">Location:</span>
                        <span class="info-value">Addis Ababa, Ethiopia</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Education:</span>
                        <span class="info-value">B.Sc. Software Engineering</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Experience:</span>
                        <span class="info-value">3+ Years Learning</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Freelance:</span>
                        <span class="info-value">Available</span>
                    </div>
                </div>
                
                <a href="about.php" class="btn btn-primary">
                    More About Me
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="about-stats" data-aos="fade-left">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" data-count="15">0</div>
                        <div class="stat-label">Projects Completed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-count="10">0</div>
                        <div class="stat-label">Technologies</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-count="3">0</div>
                        <div class="stat-label">Years Learning</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-count="20">0</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
                
                <div class="about-image">
                    <img src="images/profile/ifa-about.jpg" alt="IFA Sanbato working" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="skills">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">My expertise</span>
            <h2 class="section-title">Technical <span>Skills</span></h2>
        </div>
        
        <?php
        $languages = getSkills('language');
        $tools = getSkills('tool');
        $frameworks = getSkills('framework');
        ?>
        
        <div class="skills-grid">
            <!-- Programming Languages -->
            <div class="skill-category" data-aos="fade-up">
                <h3><i class="fas fa-code"></i> Languages</h3>
                <div class="skill-items">
                    <?php foreach($languages as $skill): ?>
                    <div class="skill-item">
                        <div class="skill-info">
                            <span class="skill-name">
                                <i class="fab fa-<?php echo $skill['icon']; ?>"></i>
                                <?php echo $skill['name']; ?>
                            </span>
                            <span class="skill-percentage"><?php echo $skill['proficiency']; ?>%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="progress-bar" data-progress="<?php echo $skill['proficiency']; ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Tools -->
            <div class="skill-category" data-aos="fade-up" data-aos-delay="100">
                <h3><i class="fas fa-tools"></i> Tools</h3>
                <div class="skill-items">
                    <?php foreach($tools as $skill): ?>
                    <div class="skill-item">
                        <div class="skill-info">
                            <span class="skill-name">
                                <i class="fab fa-<?php echo $skill['icon']; ?>"></i>
                                <?php echo $skill['name']; ?>
                            </span>
                            <span class="skill-percentage"><?php echo $skill['proficiency']; ?>%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="progress-bar" data-progress="<?php echo $skill['proficiency']; ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Frameworks -->
            <div class="skill-category" data-aos="fade-up" data-aos-delay="200">
                <h3><i class="fas fa-cubes"></i> Frameworks</h3>
                <div class="skill-items">
                    <?php foreach($frameworks as $skill): ?>
                    <div class="skill-item">
                        <div class="skill-info">
                            <span class="skill-name">
                                <i class="fab fa-<?php echo $skill['icon']; ?>"></i>
                                <?php echo $skill['name']; ?>
                            </span>
                            <span class="skill-percentage"><?php echo $skill['proficiency']; ?>%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="progress-bar" data-progress="<?php echo $skill['proficiency']; ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="featured-projects">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">My work</span>
            <h2 class="section-title">Featured <span>Projects</span></h2>
        </div>
        
        <div class="projects-grid">
            <?php foreach($featuredProjects as $project): ?>
            <div class="project-card" data-aos="fade-up">
                <div class="project-image">
                    <img src="images/<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>" loading="lazy">
                    <div class="project-overlay">
                        <div class="project-actions">
                            <a href="<?php echo $project['github_link']; ?>" target="_blank" class="action-btn" title="View Code">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="<?php echo $project['demo_link']; ?>" target="_blank" class="action-btn" title="Live Demo">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <button class="action-btn view-details" data-project-id="<?php echo $project['id']; ?>" title="Details">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <h3><?php echo $project['title']; ?></h3>
                    <p><?php echo truncateText($project['description'], 100); ?></p>
                    <div class="project-tech">
                        <?php 
                        $techs = explode(',', $project['technologies']);
                        foreach(array_slice($techs, 0, 3) as $tech): 
                        ?>
                        <span class="tech-tag"><?php echo trim($tech); ?></span>
                        <?php endforeach; ?>
                        <?php if(count($techs) > 3): ?>
                        <span class="tech-tag">+<?php echo count($techs) - 3; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="section-footer" data-aos="fade-up">
            <a href="projects.php" class="btn btn-outline">
                View All Projects
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Latest Blog Posts -->
<section class="latest-posts">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">My thoughts</span>
            <h2 class="section-title">Latest <span>Blog Posts</span></h2>
        </div>
        
        <div class="blog-grid">
            <?php foreach($latestPosts as $post): ?>
            <article class="blog-card" data-aos="fade-up">
                <a href="blog_single.php?slug=<?php echo $post['slug']; ?>" class="blog-image">
                    <img src="images/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" loading="lazy">
                </a>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span class="blog-date">
                            <i class="far fa-calendar"></i> <?php echo formatDate($post['created_at']); ?>
                        </span>
                        <span class="blog-category"><?php echo $post['category']; ?></span>
                    </div>
                    <h3>
                        <a href="blog_single.php?slug=<?php echo $post['slug']; ?>">
                            <?php echo $post['title']; ?>
                        </a>
                    </h3>
                    <p><?php echo truncateText($post['excerpt'] ?? $post['content'], 120); ?></p>
                    <a href="blog_single.php?slug=<?php echo $post['slug']; ?>" class="read-more">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div class="section-footer" data-aos="fade-up">
            <a href="blog.php" class="btn btn-outline">
                View All Posts
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Contact CTA Section -->
<section class="contact-cta">
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2>Let's work together</h2>
            <p>Have a project in mind? I'd love to hear about it. Let's discuss how we can bring your ideas to life.</p>
            <a href="contact.php" class="btn btn-primary btn-large">
                Get In Touch
                <i class="fas fa-paper-plane"></i>
            </a>
        </div>
    </div>
</section>

<!-- Project Details Modal -->
<div class="modal" id="projectModal">
    <div class="modal-content">
        <button class="modal-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-body">
            <!-- Loaded dynamically -->
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>