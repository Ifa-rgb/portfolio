<?php
/**
 * Blog Page
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$pageTitle = 'Blog - IFA Sanbato';
include 'includes/header.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';

if($search) {
    $posts = searchBlogPosts($search);
} else {
    $posts = getBlogPosts($page, 6);
}

// Get total posts count for pagination
$db = new Database();
$db->query("SELECT COUNT(*) as total FROM blogs WHERE published = 1");
$totalPosts = $db->single()['total'];
$totalPages = ceil($totalPosts / 6);

// Get featured post
$featured = getFeaturedPosts(1)[0] ?? null;
?>

<!-- Blog Hero -->
<section class="page-hero blog-hero">
    <div class="container">
        <h1 data-aos="fade-up">My <span>Blog</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Thoughts, tutorials, and insights about development</p>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-page">
    <div class="container">
        <!-- Search and Categories -->
        <div class="blog-toolbar" data-aos="fade-up">
            <div class="blog-search">
                <form action="blog.php" method="GET" class="search-form">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search articles..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="blog-categories">
                <a href="blog.php" class="category-btn <?php echo !$category ? 'active' : ''; ?>">All</a>
                <a href="blog.php?category=programming" class="category-btn">Programming</a>
                <a href="blog.php?category=design" class="category-btn">Design</a>
                <a href="blog.php?category=backend" class="category-btn">Backend</a>
                <a href="blog.php?category=frontend" class="category-btn">Frontend</a>
                <a href="blog.php?category=career" class="category-btn">Career</a>
            </div>
        </div>
        
        <!-- Featured Post -->
        <?php if($featured && $page == 1 && !$search && !$category): ?>
        <div class="featured-post" data-aos="fade-up">
            <div class="featured-image">
                <img src="images/<?php echo $featured['image']; ?>" alt="<?php echo $featured['title']; ?>">
            </div>
            <div class="featured-content">
                <span class="featured-badge">Featured</span>
                <h2><?php echo $featured['title']; ?></h2>
                <p><?php echo truncateText($featured['excerpt'] ?? $featured['content'], 200); ?></p>
                <div class="featured-meta">
                    <span><i class="far fa-calendar"></i> <?php echo formatDate($featured['created_at']); ?></span>
                    <span><i class="far fa-user"></i> <?php echo $featured['author']; ?></span>
                    <span><i class="far fa-eye"></i> <?php echo number_format($featured['views']); ?> views</span>
                </div>
                <a href="blog_single.php?slug=<?php echo $featured['slug']; ?>" class="btn btn-primary">
                    Read Article <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php if(empty($posts)): ?>
                <div class="no-posts">
                    <i class="fas fa-newspaper"></i>
                    <h3>No posts found</h3>
                    <p>Check back later for new content!</p>
                </div>
            <?php else: ?>
                <?php foreach($posts as $index => $post): ?>
                <article class="blog-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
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
                        <div class="blog-footer">
                            <span class="blog-author">
                                <i class="far fa-user"></i> <?php echo $post['author']; ?>
                            </span>
                            <a href="blog_single.php?slug=<?php echo $post['slug']; ?>" class="read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($totalPages > 1 && !$search && !$category): ?>
        <div class="pagination" data-aos="fade-up">
            <?php if($page > 1): ?>
            <a href="blog.php?page=<?php echo $page - 1; ?>" class="page-link prev">
                <i class="fas fa-chevron-left"></i> Previous
            </a>
            <?php endif; ?>
            
            <div class="page-numbers">
                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="blog.php?page=<?php echo $i; ?>" class="page-number <?php echo $i == $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
            </div>
            
            <?php if($page < $totalPages): ?>
            <a href="blog.php?page=<?php echo $page + 1; ?>" class="page-link next">
                Next <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
