<?php
/**
 * Projects Page
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$pageTitle = 'Projects - IFA Sanbato';
include 'includes/header.php';

// Get category filter
$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$projects = getProjects($category);
?>

<!-- Projects Hero -->
<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">My <span>Projects</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">A showcase of my work and contributions</p>
    </div>
</section>

<!-- Projects Section -->
<section class="projects-page">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="project-filters" data-aos="fade-up">
            <button class="filter-btn <?php echo $category == 'all' ? 'active' : ''; ?>" data-filter="all">
                All Projects
            </button>
            <button class="filter-btn <?php echo $category == 'frontend' ? 'active' : ''; ?>" data-filter="frontend">
                Frontend
            </button>
            <button class="filter-btn <?php echo $category == 'backend' ? 'active' : ''; ?>" data-filter="backend">
                Backend
            </button>
            <button class="filter-btn <?php echo $category == 'fullstack' ? 'active' : ''; ?>" data-filter="fullstack">
                Full Stack
            </button>
        </div>
        
        <!-- Projects Grid -->
        <div class="projects-grid" id="projectsGrid">
            <?php if(empty($projects)): ?>
                <div class="no-projects">
                    <i class="fas fa-folder-open"></i>
                    <h3>No projects found</h3>
                    <p>Check back later for new projects!</p>
                </div>
            <?php else: ?>
                <?php foreach($projects as $index => $project): ?>
                <div class="project-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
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
                        <span class="project-category"><?php echo ucfirst($project['category']); ?></span>
                    </div>
                    <div class="project-info">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo truncateText($project['description'], 120); ?></p>
                        <div class="project-tech">
                            <?php 
                            $techs = explode(',', $project['technologies']);
                            foreach($techs as $tech): 
                            ?>
                            <span class="tech-tag"><?php echo trim($tech); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Project Modal -->
<div class="modal" id="projectModal">
    <div class="modal-content">
        <button class="modal-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-body" id="projectModalBody">
            <!-- Loaded dynamically -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.dataset.filter;
            window.location.href = `projects.php?category=${filter}`;
        });
    });
    
    // Project details modal
    const viewButtons = document.querySelectorAll('.view-details');
    const modal = document.getElementById('projectModal');
    const modalBody = document.getElementById('projectModalBody');
    const closeBtn = document.querySelector('.modal-close');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const projectId = this.dataset.projectId;
            
            try {
                const response = await fetch(`php/get_project.php?id=${projectId}`);
                const project = await response.json();
                
                modalBody.innerHTML = `
                    <div class="project-detail">
                        <img src="images/${project.image}" alt="${project.title}">
                        <h2>${project.title}</h2>
                        <div class="project-meta">
                            <span class="category">${project.category}</span>
                            <span class="date">${new Date(project.created_at).toLocaleDateString()}</span>
                        </div>
                        <p>${project.description}</p>
                        <div class="tech-stack">
                            <h3>Technologies Used</h3>
                            <div class="tech-tags">
                                ${project.technologies.split(',').map(tech => `<span class="tech-tag">${tech.trim()}</span>`).join('')}
                            </div>
                        </div>
                        <div class="project-links">
                            <a href="${project.github_link}" target="_blank" class="btn btn-outline">
                                <i class="fab fa-github"></i> View Code
                            </a>
                            <a href="${project.demo_link}" target="_blank" class="btn btn-primary">
                                <i class="fas fa-external-link-alt"></i> Live Demo
                            </a>
                        </div>
                    </div>
                `;
                
                modal.classList.add('active');
            } catch(error) {
                console.error('Error loading project details:', error);
            }
        });
    });
    
    closeBtn.addEventListener('click', () => {
        modal.classList.remove('active');
    });
    
    window.addEventListener('click', (e) => {
        if(e.target === modal) {
            modal.classList.remove('active');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>