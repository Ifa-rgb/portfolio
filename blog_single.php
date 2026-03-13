<?php
/**
 * Single Blog Post Page
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if(empty($slug)) {
    header('Location: blog.php');
    exit();
}

$post = getBlogPost($slug);

if(!$post) {
    header('Location: blog.php');
    exit();
}

// Update view count
$db = new Database();
$db->query("UPDATE blogs SET views = views + 1 WHERE id = :id");
$db->bind(':id', $post['id']);
$db->execute();

$pageTitle = $post['title'] . ' - IFA Sanbato Blog';
include 'includes/header.php';

// Get related posts
$db->query("SELECT * FROM blogs WHERE category = :category AND id != :id AND published = 1 ORDER BY created_at DESC LIMIT 3");
$db->bind(':category', $post['category']);
$db->bind(':id', $post['id']);
$relatedPosts = $db->resultSet();
?>

<!-- Blog Single Section -->
<section class="blog-single">
    <div class="container">
        <article class="blog-article">
            <!-- Article Header -->
            <header class="article-header" data-aos="fade-up">
                <h1><?php echo $post['title']; ?></h1>
                
                <div class="article-meta">
                    <div class="meta-item">
                        <i class="far fa-calendar"></i>
                        <span><?php echo formatDate($post['created_at']); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-user"></i>
                        <span><?php echo $post['author']; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-folder"></i>
                        <span><?php echo $post['category']; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-eye"></i>
                        <span><?php echo number_format($post['views']); ?> views</span>
                    </div>
                </div>
            </header>
            
            <!-- Article Image -->
            <div class="article-image" data-aos="fade-up">
                <img src="images/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>">
            </div>
            
            <!-- Article Content -->
            <div class="article-content" data-aos="fade-up">
                <?php echo $post['content']; ?>
            </div>
            
            <!-- Article Footer -->
            <footer class="article-footer" data-aos="fade-up">
                <div class="article-tags">
                    <span class="tag-label">Tags:</span>
                    <a href="#" class="tag"><?php echo $post['category']; ?></a>
                    <a href="#" class="tag">Programming</a>
                    <a href="#" class="tag">Web Development</a>
                </div>
                
                <div class="article-share">
                    <span class="share-label">Share:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/blog_single.php?slug=' . $post['slug']); ?>" target="_blank" class="share-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/blog_single.php?slug=' . $post['slug']); ?>&text=<?php echo urlencode($post['title']); ?>" target="_blank" class="share-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(SITE_URL . '/blog_single.php?slug=' . $post['slug']); ?>" target="_blank" class="share-btn linkedin">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://t.me/share/url?url=<?php echo urlencode(SITE_URL . '/blog_single.php?slug=' . $post['slug']); ?>&text=<?php echo urlencode($post['title']); ?>" target="_blank" class="share-btn telegram">
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                </div>
            </footer>
            
            <!-- Author Bio -->
            <div class="author-bio" data-aos="fade-up">
                <img src="images/profile/ifa-sanbato.jpg" alt="IFA Sanbato" class="author-image">
                <div class="author-info">
                    <h4>About IFA Sanbato</h4>
                    <p>Software Engineering student and Full Stack Developer passionate about creating elegant web solutions. Sharing knowledge and experiences through this blog.</p>
                    <div class="author-social">
                        <a href="<?php echo getSetting('github_url'); ?>" target="_blank"><i class="fab fa-github"></i></a>
                        <a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="<?php echo getSetting('telegram_url'); ?>" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Comments Section -->
            <div class="comments-section" data-aos="fade-up">
                <h3>Comments</h3>
                
                <div class="comments-list" id="commentsList">
                    <!-- Comments will be loaded here -->
                </div>
                
                <div class="comment-form">
                    <h4>Leave a Comment</h4>
                    <form id="commentForm">
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" id="commentName" placeholder="Your Name" required>
                            </div>
                            <div class="form-group">
                                <input type="email" id="commentEmail" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea id="commentContent" placeholder="Your Comment" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Post Comment</button>
                    </form>
                </div>
            </div>
        </article>
        
        <!-- Sidebar -->
        <aside class="blog-sidebar">
            <!-- Author Widget -->
            <div class="sidebar-widget author-widget" data-aos="fade-left">
                <h3>About Author</h3>
                <div class="author-card">
                    <img src="images/profile/ifa-sanbato.jpg" alt="IFA Sanbato">
                    <h4>IFA Sanbato</h4>
                    <p>Software Engineering Student & Full Stack Developer</p>
                    <div class="author-social">
                        <a href="<?php echo getSetting('github_url'); ?>" target="_blank"><i class="fab fa-github"></i></a>
                        <a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="<?php echo getSetting('telegram_url'); ?>" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Related Posts Widget -->
            <?php if(!empty($relatedPosts)): ?>
            <div class="sidebar-widget related-widget" data-aos="fade-left" data-aos-delay="100">
                <h3>Related Posts</h3>
                <div class="related-posts">
                    <?php foreach($relatedPosts as $related): ?>
                    <a href="blog_single.php?slug=<?php echo $related['slug']; ?>" class="related-post">
                        <img src="images/<?php echo $related['image']; ?>" alt="<?php echo $related['title']; ?>">
                        <div class="related-info">
                            <h4><?php echo $related['title']; ?></h4>
                            <span><?php echo formatDate($related['created_at']); ?></span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Categories Widget -->
            <div class="sidebar-widget categories-widget" data-aos="fade-left" data-aos-delay="200">
                <h3>Categories</h3>
                <ul class="categories-list">
                    <li><a href="#">Programming <span>12</span></a></li>
                    <li><a href="#">Web Design <span>8</span></a></li>
                    <li><a href="#">Backend <span>6</span></a></li>
                    <li><a href="#">Frontend <span>9</span></a></li>
                    <li><a href="#">Career <span>4</span></a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load comments
    loadComments(<?php echo $post['id']; ?>);
    
    // Comment form submission
    const commentForm = document.getElementById('commentForm');
    
    commentForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const name = document.getElementById('commentName').value;
        const email = document.getElementById('commentEmail').value;
        const content = document.getElementById('commentContent').value;
        const postId = <?php echo $post['id']; ?>;
        
        try {
            const response = await fetch('php/add_comment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ postId, name, email, content })
            });
            
            const result = await response.json();
            
            if(result.success) {
                alert('Comment posted successfully! It will appear after moderation.');
                commentForm.reset();
                loadComments(postId);
            } else {
                alert('Error posting comment: ' + result.message);
            }
        } catch(error) {
            console.error('Error:', error);
            alert('Error posting comment. Please try again.');
        }
    });
});

async function loadComments(postId) {
    try {
        const response = await fetch(`php/get_comments.php?post_id=${postId}`);
        const comments = await response.json();
        
        const commentsList = document.getElementById('commentsList');
        
        if(comments.length === 0) {
            commentsList.innerHTML = '<p class="no-comments">No comments yet. Be the first to comment!</p>';
            return;
        }
        
        commentsList.innerHTML = comments.map(comment => `
            <div class="comment">
                <div class="comment-header">
                    <strong>${comment.name}</strong>
                    <span>${new Date(comment.created_at).toLocaleDateString()}</span>
                </div>
                <div class="comment-content">
                    ${comment.content}
                </div>
            </div>
        `).join('');
    } catch(error) {
        console.error('Error loading comments:', error);
    }
}
</script>

<?php include 'includes/footer.php'; ?>