<?php
/**
 * Email System
 * Handle all email notifications and communications
 */

class EmailSystem {
    private $smtp_host;
    private $smtp_port;
    private $smtp_user;
    private $smtp_pass;
    private $from_email;
    private $from_name;
    
    public function __construct() {
        $this->smtp_host = SMTP_HOST;
        $this->smtp_port = SMTP_PORT;
        $this->smtp_user = SMTP_USER;
        $this->smtp_pass = SMTP_PASS;
        $this->from_email = SMTP_FROM;
        $this->from_name = SITE_NAME;
    }
    
    /**
     * Send email using PHPMailer
     */
    public function sendEmail($to, $subject, $message, $is_html = true) {
        try {
            require_once 'phpmailer/PHPMailer.php';
            require_once 'phpmailer/SMTP.php';
            require_once 'phpmailer/Exception.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp_user;
            $mail->Password = $this->smtp_pass;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->smtp_port;
            
            // Recipients
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML($is_html);
            $mail->Subject = $subject;
            $mail->Body = $message;
            
            if (!$is_html) {
                $mail->AltBody = strip_tags($message);
            }
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send welcome email
     */
    public function sendWelcomeEmail($user_email, $username) {
        $subject = "Welcome to " . SITE_NAME . "!";
        
        $message = $this->getEmailTemplate('welcome', [
            'username' => $username,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL,
            'login_url' => SITE_URL . '/login.php'
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send deposit confirmation
     */
    public function sendDepositConfirmation($user_email, $username, $amount, $currency, $tx_hash) {
        $subject = "Deposit Confirmed - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('deposit_confirmation', [
            'username' => $username,
            'amount' => $amount,
            'currency' => $currency,
            'tx_hash' => $tx_hash,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send withdrawal confirmation
     */
    public function sendWithdrawalConfirmation($user_email, $username, $amount, $currency, $address, $tx_hash) {
        $subject = "Withdrawal Processed - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('withdrawal_confirmation', [
            'username' => $username,
            'amount' => $amount,
            'currency' => $currency,
            'address' => $address,
            'tx_hash' => $tx_hash,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send big win notification
     */
    public function sendBigWinNotification($user_email, $username, $amount, $currency, $game, $multiplier) {
        $subject = "🎉 Big Win! - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('big_win', [
            'username' => $username,
            'amount' => $amount,
            'currency' => $currency,
            'game' => $game,
            'multiplier' => $multiplier,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send password reset email
     */
    public function sendPasswordReset($user_email, $username, $reset_token) {
        $subject = "Password Reset - " . SITE_NAME;
        
        $reset_url = SITE_URL . '/reset-password.php?token=' . $reset_token;
        
        $message = $this->getEmailTemplate('password_reset', [
            'username' => $username,
            'reset_url' => $reset_url,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send KYC approval notification
     */
    public function sendKYCApproval($user_email, $username) {
        $subject = "KYC Approved - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('kyc_approved', [
            'username' => $username,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send KYC rejection notification
     */
    public function sendKYCRejection($user_email, $username, $reason) {
        $subject = "KYC Update - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('kyc_rejected', [
            'username' => $username,
            'reason' => $reason,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send VIP level upgrade notification
     */
    public function sendVIPUpgrade($user_email, $username, $new_level, $benefits) {
        $subject = "🎉 VIP Level Upgraded! - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('vip_upgrade', [
            'username' => $username,
            'new_level' => $new_level,
            'benefits' => $benefits,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Send security alert
     */
    public function sendSecurityAlert($user_email, $username, $alert_type, $details) {
        $subject = "Security Alert - " . SITE_NAME;
        
        $message = $this->getEmailTemplate('security_alert', [
            'username' => $username,
            'alert_type' => $alert_type,
            'details' => $details,
            'site_name' => SITE_NAME,
            'site_url' => SITE_URL
        ]);
        
        return $this->sendEmail($user_email, $subject, $message);
    }
    
    /**
     * Get email template
     */
    private function getEmailTemplate($template, $data) {
        $template_file = "email_templates/{$template}.html";
        
        if (file_exists($template_file)) {
            $content = file_get_contents($template_file);
            
            // Replace placeholders
            foreach ($data as $key => $value) {
                $content = str_replace("{{" . $key . "}}", $value, $content);
            }
            
            return $content;
        } else {
            // Fallback template
            return $this->getFallbackTemplate($template, $data);
        }
    }
    
    /**
     * Get fallback email template
     */
    private function getFallbackTemplate($template, $data) {
        $site_name = SITE_NAME;
        $site_url = SITE_URL;
        
        switch ($template) {
            case 'welcome':
                return "
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                    <h2 style='color: #ffd700;'>Welcome to {$site_name}!</h2>
                    <p>Hello {$data['username']},</p>
                    <p>Welcome to {$site_name}! Your account has been successfully created.</p>
                    <p>You can now login and start playing our amazing casino games.</p>
                    <a href='{$data['login_url']}' style='background: #ffd700; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Login Now</a>
                    <p>Best regards,<br>{$site_name} Team</p>
                </div>";
                
            case 'deposit_confirmation':
                return "
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                    <h2 style='color: #28a745;'>Deposit Confirmed!</h2>
                    <p>Hello {$data['username']},</p>
                    <p>Your deposit of {$data['amount']} {$data['currency']} has been confirmed.</p>
                    <p>Transaction Hash: {$data['tx_hash']}</p>
                    <p>Your balance has been updated. Enjoy playing!</p>
                    <a href='{$site_url}' style='background: #ffd700; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Play Now</a>
                    <p>Best regards,<br>{$site_name} Team</p>
                </div>";
                
            case 'withdrawal_confirmation':
                return "
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                    <h2 style='color: #28a745;'>Withdrawal Processed!</h2>
                    <p>Hello {$data['username']},</p>
                    <p>Your withdrawal of {$data['amount']} {$data['currency']} has been processed.</p>
                    <p>Address: {$data['address']}</p>
                    <p>Transaction Hash: {$data['tx_hash']}</p>
                    <p>Best regards,<br>{$site_name} Team</p>
                </div>";
                
            case 'big_win':
                return "
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                    <h2 style='color: #ffd700;'>🎉 Big Win! 🎉</h2>
                    <p>Hello {$data['username']},</p>
                    <p>Congratulations! You won {$data['amount']} {$data['currency']} in {$data['game']}!</p>
                    <p>Multiplier: {$data['multiplier']}x</p>
                    <p>Your winnings have been added to your balance.</p>
                    <a href='{$site_url}' style='background: #ffd700; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Play Again</a>
                    <p>Best regards,<br>{$site_name} Team</p>
                </div>";
                
            default:
                return "
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                    <h2>{$site_name}</h2>
                    <p>Hello {$data['username']},</p>
                    <p>This is a notification from {$site_name}.</p>
                    <p>Best regards,<br>{$site_name} Team</p>
                </div>";
        }
    }
    
    /**
     * Send bulk email to users
     */
    public function sendBulkEmail($user_ids, $subject, $message) {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT email, username FROM users WHERE id IN (" . implode(',', array_fill(0, count($user_ids), '?')) . ")");
        $stmt->execute($user_ids);
        $users = $stmt->fetchAll();
        
        $success_count = 0;
        foreach ($users as $user) {
            if ($this->sendEmail($user['email'], $subject, $message)) {
                $success_count++;
            }
        }
        
        return $success_count;
    }
    
    /**
     * Send admin notification
     */
    public function sendAdminNotification($subject, $message) {
        $pdo = getDBConnection();
        
        $stmt = $pdo->query("SELECT email FROM admins WHERE status = 'active'");
        $admins = $stmt->fetchAll();
        
        $success_count = 0;
        foreach ($admins as $admin) {
            if ($this->sendEmail($admin['email'], $subject, $message)) {
                $success_count++;
            }
        }
        
        return $success_count;
    }
}

// Initialize email system
$emailSystem = new EmailSystem();
?> 