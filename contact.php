<?php
/**
 * Contact Page
 */

require_once 'php/config.php';
require_once 'php/functions.php';

$pageTitle = 'Contact IFA Sanbato';
include 'includes/header.php';
?>

<!-- Contact Hero -->
<section class="page-hero contact-hero">
    <div class="container">
        <h1 data-aos="fade-up">Get In <span>Touch</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Have a project in mind? Let's discuss how we can work together</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-page">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info" data-aos="fade-right">
                <h2>Let's Connect</h2>
                <p>I'm always interested in hearing about new opportunities, collaborations, or just having a chat about technology.</p>
                
                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Location</h3>
                            <p>Addis Ababa, Ethiopia</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="far fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email</h3>
                            <p><a href="mailto:<?php echo getSetting('email'); ?>"><?php echo getSetting('email'); ?></a></p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fab fa-github"></i>
                        </div>
                        <div class="info-content">
                            <h3>GitHub</h3>
                            <p><a href="<?php echo getSetting('github_url'); ?>" target="_blank">@ifasanbato</a></p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <div class="info-content">
                            <h3>LinkedIn</h3>
                            <p><a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank">Connect with me</a></p>
                        </div>
                    </div>
                </div>
                
                <!-- Newsletter Signup -->
                <div class="newsletter-signup" data-aos="fade-up">
                    <h3><i class="fas fa-envelope-open-text"></i> Stay Updated</h3>
                    <p>Subscribe to my newsletter for the latest projects, blog posts, and tech insights.</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Enter your email" required>
                            <button type="submit">
                                <i class="fas fa-paper-plane"></i>
                                Subscribe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Enhanced Contact Form -->
            <div class="contact-form" data-aos="fade-left">
                <h2>Send a Message</h2>
                <p>Ready to start a project or just want to chat? I'd love to hear from you.</p>
                
                <!-- Project Type Selection -->
                <div class="project-types">
                    <h4>What type of project?</h4>
                    <div class="type-buttons">
                        <button type="button" class="type-btn" data-type="web">
                            <i class="fas fa-globe"></i>
                            Web Development
                        </button>
                        <button type="button" class="type-btn" data-type="mobile">
                            <i class="fas fa-mobile-alt"></i>
                            Mobile App
                        </button>
                        <button type="button" class="type-btn" data-type="consultation">
                            <i class="fas fa-comments"></i>
                            Consultation
                        </button>
                        <button type="button" class="type-btn" data-type="other">
                            <i class="fas fa-question"></i>
                            Other
                        </button>
                    </div>
                </div>
                
                <form class="contact-form-main" id="contactForm" method="POST" action="php/send_message.php">
                    <input type="hidden" name="project_type" id="projectType" value="">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="company">Company/Organization</label>
                            <input type="text" id="company" name="company">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="budget">Budget Range</label>
                            <select id="budget" name="budget">
                                <option value="">Select budget</option>
                                <option value="under-1000">Under $1,000</option>
                                <option value="1000-5000">$1,000 - $5,000</option>
                                <option value="5000-10000">$5,000 - $10,000</option>
                                <option value="10000-plus">$10,000+</option>
                                <option value="discuss">Let's discuss</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="timeline">Timeline</label>
                            <select id="timeline" name="timeline">
                                <option value="">Select timeline</option>
                                <option value="asap">ASAP</option>
                                <option value="1-month">Within 1 month</option>
                                <option value="2-3-months">2-3 months</option>
                                <option value="3-plus-months">3+ months</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Project Details *</label>
                        <textarea id="message" name="message" rows="6" placeholder="Tell me about your project, goals, and any specific requirements..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="source">How did you find me?</label>
                        <select id="source" name="source">
                            <option value="">Select source</option>
                            <option value="google">Google Search</option>
                            <option value="github">GitHub</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="referral">Referral</option>
                            <option value="social-media">Social Media</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Phone</h3>
                            <p>+251 912 345 678</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h3>Working Hours</h3>
                            <p>Mon - Fri: 9:00 - 18:00 (EAT)</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-social">
                    <h3>Follow Me</h3>
                    <div class="social-links">
                        <a href="<?php echo getSetting('github_url'); ?>" target="_blank" class="social-link">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="<?php echo getSetting('linkedin_url'); ?>" target="_blank" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="<?php echo getSetting('telegram_url'); ?>" target="_blank" class="social-link">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-dev"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-wrapper" data-aos="fade-left">
                <h2>Send a Message</h2>
                <p>Fill out the form below and I'll get back to you as soon as possible.</p>
                
                <form id="contactForm" class="contact-form">
                    <!-- Honeypot fields for spam prevention -->
                    <div style="opacity: 0; position: absolute; top: 0; left: 0; height: 0; width: 0; z-index: -1;">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                        <input type="text" name="url" tabindex="-1" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="your@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required placeholder="What's this about?">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required placeholder="Your message..."></textarea>
                    </div>
                    
                    <div class="form-response" id="formResponse"></div>
                    
                    <button type="submit" class="btn btn-primary btn-large" id="submitBtn">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section" data-aos="fade-up">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d252234.06238547118!2d38.64624455!3d8.980601!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b85cef5ab402d%3A0x8467b6b037a24d49!2sAddis%20Ababa%2C%20Ethiopia!5e0!3m2!1sen!2sus!4v1712934567890!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const formResponse = document.getElementById('formResponse');
    
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Sending...</span><i class="fas fa-spinner fa-spin"></i>';
        
        const formData = new FormData(contactForm);
        
        try {
            const response = await fetch('php/send_message.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if(result.success) {
                formResponse.innerHTML = '<div class="alert alert-success">' + result.message + '</div>';
                contactForm.reset();
            } else {
                if(result.errors) {
                    formResponse.innerHTML = '<div class="alert alert-error">' + result.errors.join('<br>') + '</div>';
                } else {
                    formResponse.innerHTML = '<div class="alert alert-error">' + result.message + '</div>';
                }
            }
        } catch(error) {
            console.error('Error:', error);
            formResponse.innerHTML = '<div class="alert alert-error">An error occurred. Please try again.</div>';
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>Send Message</span><i class="fas fa-paper-plane"></i>';
            
            // Scroll to response
            formResponse.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
