<?php
/**
 * About Page
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$pageTitle = 'About IFA Sanbato - Software Engineering Student';
include 'includes/header.php';
?>

<!-- About Hero Section -->
<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">About <span>Me</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Get to know the person behind the code</p>
    </div>
</section>

<!-- Detailed About Section -->
<section class="about-detailed">
    <div class="container">
        <div class="about-grid">
            <div class="about-image" data-aos="fade-right">
                <img src="images/profile/ifa-detailed.jpg" alt="IFA Sanbato" class="main-image">
                <div class="experience-badge">
                    <span class="years">3+</span>
                    <span class="text">Years of<br>Learning</span>
                </div>
            </div>
            
            <div class="about-content" data-aos="fade-left">
                <h2>Software Engineering Student & Full Stack Developer</h2>
                
                <p>I'm IFA Sanbato, a passionate Software Engineering student based in Addis Ababa, Ethiopia. My journey in technology began three years ago when I wrote my first line of HTML, and since then, I've been on an exciting path of continuous learning and growth.</p>
                
                <p>Currently pursuing my Bachelor's degree in Software Engineering, I've developed a strong foundation in both frontend and backend technologies. I believe in writing clean, maintainable code and creating user experiences that are both beautiful and functional.</p>
                
                <div class="personal-info">
                    <div class="info-row">
                        <div class="info-item">
                            <i class="fas fa-user"></i>
                            <strong>Name:</strong>
                            <span>IFA Sanbato</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Location:</strong>
                            <span>Addis Ababa, Ethiopia</span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-item">
                            <i class="fas fa-graduation-cap"></i>
                            <strong>Education:</strong>
                            <span>B.Sc. Software Engineering</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <strong>Email:</strong>
                            <span>contact@ifasanbato.dev</span>
                        </div>
                    </div>
                </div>
                
                <div class="about-cta">
                    <a href="contact.php" class="btn btn-primary">Hire Me</a>
                    <a href="downloads/IFA_Sanbato_CV.pdf" class="btn btn-outline" download>
                        <i class="fas fa-download"></i> Download CV
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Education Timeline -->
        <div class="education-timeline" data-aos="fade-up">
            <h3>Education & Learning Journey</h3>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2022 - Present</div>
                    <div class="timeline-content">
                        <h4>B.Sc. in Software Engineering</h4>
                        <p>Addis Ababa University</p>
                        <p>Focusing on full-stack development, algorithms, and software architecture.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2021 - 2022</div>
                    <div class="timeline-content">
                        <h4>Web Development Bootcamp</h4>
                        <p>Online Certification</p>
                        <p>Intensive training in modern web technologies and best practices.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2020 - 2021</div>
                    <div class="timeline-content">
                        <h4>Self-Taught Developer</h4>
                        <p>Personal Projects & Online Courses</p>
                        <p>Started learning HTML, CSS, and JavaScript through online resources.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Career Goals -->
        <div class="career-goals" data-aos="fade-up">
            <h3>Career Goals & Aspirations</h3>
            
            <div class="goals-grid">
                <div class="goal-card">
                    <i class="fas fa-rocket"></i>
                    <h4>Short Term</h4>
                    <p>Graduate with honors and secure a position as a Junior Full Stack Developer at an innovative tech company.</p>
                </div>
                
                <div class="goal-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Mid Term</h4>
                    <p>Become a Senior Developer specializing in scalable web applications and cloud architecture.</p>
                </div>
                
                <div class="goal-card">
                    <i class="fas fa-users"></i>
                    <h4>Long Term</h4>
                    <p>Lead development teams and contribute to open-source projects while mentoring aspiring developers in Ethiopia.</p>
                </div>
            </div>
        </div>
        
        <!-- Interests -->
        <div class="interests" data-aos="fade-up">
            <h3>Outside of Coding</h3>
            
            <div class="interests-grid">
                <div class="interest-item">
                    <i class="fas fa-book"></i>
                    <span>Reading Tech Blogs</span>
                </div>
                <div class="interest-item">
                    <i class="fas fa-chess"></i>
                    <span>Chess</span>
                </div>
                <div class="interest-item">
                    <i class="fas fa-music"></i>
                    <span>Music Production</span>
                </div>
                <div class="interest-item">
                    <i class="fas fa-plane"></i>
                    <span>Travel</span>
                </div>
                <div class="interest-item">
                    <i class="fas fa-coffee"></i>
                    <span>Coffee Enthusiast</span>
                </div>
                <div class="interest-item">
                    <i class="fas fa-gamepad"></i>
                    <span>Gaming</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
