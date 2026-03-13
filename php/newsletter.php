<?php
/**
 * Newsletter Management System
 * Handle subscriptions and email campaigns
 */

class Newsletter {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Subscribe user to newsletter
     */
    public function subscribe($email, $name = null) {
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email address'];
        }
        
        // Check if already subscribed
        $this->db->query("SELECT id FROM newsletter_subscribers WHERE email = :email");
        $this->db->bind(':email', $email);
        
        if ($this->db->single()) {
            return ['success' => false, 'message' => 'Email already subscribed'];
        }
        
        // Generate verification token
        $token = bin2hex(random_bytes(32));
        
        // Insert subscriber
        $this->db->query("
            INSERT INTO newsletter_subscribers (email, name, verification_token, subscribed_at) 
            VALUES (:email, :name, :token, NOW())
        ");
        $this->db->bind(':email', $email);
        $this->db->bind(':name', $name);
        $this->db->bind(':token', $token);
        
        if ($this->db->execute()) {
            // Send verification email
            $this->sendVerificationEmail($email, $name, $token);
            return ['success' => true, 'message' => 'Please check your email to confirm subscription'];
        }
        
        return ['success' => false, 'message' => 'Subscription failed. Please try again.'];
    }
    
    /**
     * Verify email subscription
     */
    public function verifySubscription($token) {
        $this->db->query("
            UPDATE newsletter_subscribers 
            SET is_verified = 1, verified_at = NOW() 
            WHERE verification_token = :token AND is_verified = 0
        ");
        $this->db->bind(':token', $token);
        
        if ($this->db->execute() && $this->db->rowCount() > 0) {
            return ['success' => true, 'message' => 'Email verified successfully!'];
        }
        
        return ['success' => false, 'message' => 'Invalid or expired verification token'];
    }
    
    /**
     * Unsubscribe user
     */
    public function unsubscribe($email, $token = null) {
        $query = "UPDATE newsletter_subscribers SET is_active = 0, unsubscribed_at = NOW() WHERE email = :email";
        $this->db->query($query);
        $this->db->bind(':email', $email);
        
        if ($this->db->execute()) {
            return ['success' => true, 'message' => 'Successfully unsubscribed'];
        }
        
        return ['success' => false, 'message' => 'Unsubscribe failed'];
    }
    
    /**
     * Get all active subscribers
     */
    public function getActiveSubscribers() {
        $this->db->query("
            SELECT * FROM newsletter_subscribers 
            WHERE is_active = 1 AND is_verified = 1 
            ORDER BY subscribed_at DESC
        ");
        
        return $this->db->resultSet();
    }
    
    /**
     * Send newsletter to all subscribers
     */
    public function sendNewsletter($subject, $content, $template = 'default') {
        $subscribers = $this->getActiveSubscribers();
        $sent = 0;
        $failed = 0;
        
        foreach ($subscribers as $subscriber) {
            $personalizedContent = $this->personalizeContent($content, $subscriber);
            $htmlContent = $this->applyTemplate($personalizedContent, $template, $subscriber);
            
            if ($this->sendEmail($subscriber['email'], $subject, $htmlContent)) {
                $sent++;
                $this->logEmailSent($subscriber['id'], $subject);
            } else {
                $failed++;
            }
        }
        
        return [
            'success' => true,
            'sent' => $sent,
            'failed' => $failed,
            'total' => count($subscribers)
        ];
    }
    
    /**
     * Send verification email
     */
    private function sendVerificationEmail($email, $name, $token) {
        $verifyUrl = SITE_URL . "/verify-newsletter.php?token=" . $token;
        
        $subject = "Confirm your newsletter subscription";
        $content = "
            <h2>Welcome to IFA Sanbato's Newsletter!</h2>
            <p>Hi " . ($name ?: 'there') . ",</p>
            <p>Thank you for subscribing to my newsletter. Please click the button below to confirm your subscription:</p>
            <p><a href='{$verifyUrl}' style='background: #0066cc; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block;'>Confirm Subscription</a></p>
            <p>If the button doesn't work, copy and paste this link: {$verifyUrl}</p>
            <p>Best regards,<br>IFA Sanbato</p>
        ";
        
        return $this->sendEmail($email, $subject, $content);
    }
    
    /**
     * Personalize content for subscriber
     */
    private function personalizeContent($content, $subscriber) {
        $replacements = [
            '{{name}}' => $subscriber['name'] ?: 'there',
            '{{email}}' => $subscriber['email'],
            '{{unsubscribe_url}}' => SITE_URL . "/unsubscribe.php?email=" . urlencode($subscriber['email'])
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }
    
    /**
     * Apply email template
     */
    private function applyTemplate($content, $template, $subscriber) {
        $templatePath = __DIR__ . "/../templates/email/{$template}.html";
        
        if (file_exists($templatePath)) {
            $templateContent = file_get_contents($templatePath);
            return str_replace('{{content}}', $content, $templateContent);
        }
        
        // Default template
        return "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>IFA Sanbato Newsletter</title>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: #f8f9fa; padding: 30px; border-radius: 10px;'>
                    {$content}
                    <hr style='margin: 30px 0; border: none; border-top: 1px solid #ddd;'>
                    <p style='font-size: 12px; color: #666; text-align: center;'>
                        You received this email because you subscribed to IFA Sanbato's newsletter.<br>
                        <a href='{{unsubscribe_url}}'>Unsubscribe</a> | <a href='" . SITE_URL . "'>Visit Website</a>
                    </p>
                </div>
            </body>
            </html>
        ";
    }
    
    /**
     * Send email using PHP mail or SMTP
     */
    private function sendEmail($to, $subject, $content) {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: IFA Sanbato <' . ADMIN_EMAIL . '>',
            'Reply-To: ' . ADMIN_EMAIL,
            'X-Mailer: PHP/' . phpversion()
        ];
        
        return mail($to, $subject, $content, implode("\r\n", $headers));
    }
    
    /**
     * Log sent email
     */
    private function logEmailSent($subscriberId, $subject) {
        $this->db->query("
            INSERT INTO newsletter_logs (subscriber_id, subject, sent_at) 
            VALUES (:subscriber_id, :subject, NOW())
        ");
        $this->db->bind(':subscriber_id', $subscriberId);
        $this->db->bind(':subject', $subject);
        
        return $this->db->execute();
    }
}
?>