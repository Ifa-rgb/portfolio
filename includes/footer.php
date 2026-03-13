</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-brand" data-aos="fade-up">
                <h2 class="footer-logo">IFA Sanbato<span>.</span></h2>
                <p class="footer-tagline">Software Engineering Student | Full Stack Developer</p>
                <p class="footer-location"><i class="fas fa-map-marker-alt"></i> Ethiopia</p>
                
                <div class="footer-social">
                    <a href="<?php echo getSetting('github_url'); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="<?php echo getSetting('telegram_url'); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Telegram">
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                    <a href="mailto:<?php echo getSetting('email'); ?>" class="social-link" aria-label="Email">
                        <i class="far fa-envelope"></i>
                    </a>
                </div>
            </div>
            
            <div class="footer-links" data-aos="fade-up" data-aos-delay="100">
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="projects.php">Projects</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Technologies</h3>
                    <ul>
                        <li><a href="projects.php?category=frontend">Frontend</a></li>
                        <li><a href="projects.php?category=backend">Backend</a></li>
                        <li><a href="projects.php?category=fullstack">Full Stack</a></li>
                        <li><a href="skills">Skills</a></li>
                        <li><a href="blog.php">Latest Posts</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="downloads/IFA_Sanbato_CV.pdf" download>Download CV</a></li>
                        <li><a href="https://github.com/ifasanbato" target="_blank">GitHub</a></li>
                        <li><a href="https://linkedin.com/in/ifasanbato" target="_blank">LinkedIn</a></li>
                        <li><a href="https://t.me/ifasanbato" target="_blank">Telegram</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-newsletter" data-aos="fade-up" data-aos-delay="200">
                <h3>Stay Updated</h3>
                <p>Get the latest posts and projects delivered to your inbox.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <div class="input-group">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> IFA Sanbato. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<!-- Chatbot Widget -->
<?php include 'chatbot-widget.php'; ?>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/aos-init.js"></script>
<script src="js/typed-init.js"></script>
<script src="js/darkmode.js"></script>
<script src="js/chatbot.js"></script>
<script src="js/main.js"></script>
</body>
</html>
