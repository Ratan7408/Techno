<?php
/**
 * Registration Page
 * Casino Website
 */

session_start();
require_once 'includes/auth.php';

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $referral_code = $_POST['referral_code'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        $result = $auth->register($username, $email, $password, $first_name, $last_name);
        
        if ($result['success']) {
            $success = 'Registration successful! Please login.';
            // Clear form data
            $_POST = array();
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join CryptoLux Casino - Premium Gaming Experience</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 30%, #16213e 70%, #0f0f0f 100%);
            padding: 2rem 1rem;
            position: relative;
        }

        /* Animated Background Particles */
        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 215, 0, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(255, 215, 0, 0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(1deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
        }

        .register-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.08));
            backdrop-filter: blur(20px);
            border: 2px solid transparent;
            background-clip: padding-box;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 550px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 215, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            animation: slideInUp 0.8s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ffd700, #ffed4e, #ffd700, #ffb347);
            border-radius: 26px;
            z-index: -1;
            animation: gradientShift 3s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.6; }
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
        }
        
        .casino-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3); }
            50% { transform: scale(1.05); box-shadow: 0 12px 35px rgba(255, 215, 0, 0.5); }
            100% { transform: scale(1); box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3); }
        }
        
        .casino-logo i {
            font-size: 2.5rem;
            color: #000;
            font-weight: 900;
        }
        
        .register-header h1 {
            color: #fff;
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        }

        .register-header .subtitle {
            color: #ffd700;
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .security-badge {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #51cf66;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 1rem 1.2rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #ffd700;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25), 0 8px 25px rgba(255, 215, 0, 0.15);
            transform: translateY(-2px);
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 400;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffc107 100%);
            border: none;
            color: #000;
            font-weight: 700;
            padding: 1rem 2rem;
            border-radius: 12px;
            width: 100%;
            margin: 1.5rem 0 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-register:hover::before {
            left: 100%;
        }
        
        .btn-register:hover {
            background: linear-gradient(135deg, #ffed4e 0%, #ffd700 50%, #ffb347 100%);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.4);
        }

        .btn-register:active {
            transform: translateY(-1px);
        }
        
        .register-links {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .register-links a {
            color: #ffd700;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
        }

        .register-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 50%;
            background-color: #ffd700;
            transition: all 0.3s ease;
        }
        
        .register-links a:hover {
            color: #ffed4e;
            transform: translateY(-1px);
        }

        .register-links a:hover::after {
            width: 100%;
            left: 0;
        }
        
        .alert {
            border-radius: 12px;
            margin-bottom: 1.5rem;
            padding: 1rem 1.2rem;
            font-weight: 500;
            border: none;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.15), rgba(220, 53, 69, 0.1));
            border-left: 4px solid #dc3545;
            color: #ff6b6b;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.2);
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.15), rgba(40, 167, 69, 0.1));
            border-left: 4px solid #28a745;
            color: #51cf66;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.2);
        }
        
        .input-group-text {
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: #ffd700;
            border-radius: 12px 0 0 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .input-group:focus-within .input-group-text {
            background: rgba(255, 255, 255, 0.12);
            border-color: #ffd700;
            color: #ffed4e;
        }
        
        .password-toggle {
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 0 12px 12px 0;
        }
        
        .password-toggle:hover {
            color: #ffed4e;
            background: rgba(255, 255, 255, 0.12);
        }
        
        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            margin-top: 0.1rem;
            background-color: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.25rem;
        }

        .form-check-input:checked {
            background-color: #ffd700;
            border-color: #ffd700;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23000' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
        }
        
        .form-check-label {
            color: #ccc;
            font-weight: 400;
            margin-left: 0.5rem;
        }

        .form-check-label a {
            color: #ffd700;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .form-check-label a:hover {
            color: #ffed4e;
        }
        
        .strength-meter {
            height: 6px;
            border-radius: 3px;
            margin-top: 0.8rem;
            transition: all 0.4s ease;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
            position: relative;
        }

        .strength-meter::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            border-radius: 3px;
            transition: all 0.4s ease;
        }
        
        .strength-weak::after {
            background: linear-gradient(90deg, #dc3545, #ff6b6b);
            width: 25%;
        }
        
        .strength-medium::after {
            background: linear-gradient(90deg, #ffc107, #ffeb3b);
            width: 50%;
        }
        
        .strength-strong::after {
            background: linear-gradient(90deg, #28a745, #4caf50);
            width: 75%;
        }
        
        .strength-very-strong::after {
            background: linear-gradient(90deg, #20c997, #00e676);
            width: 100%;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .register-card {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }

            .casino-logo {
                width: 60px;
                height: 60px;
            }

            .casino-logo i {
                font-size: 2rem;
            }

            .register-header h1 {
                font-size: 1.5rem;
            }

            .security-badges {
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="casino-logo">
                    <i class="fas fa-crown"></i>
                </div>
                <h1>CRYPTOLUX</h1>
                <div class="subtitle">Premium Crypto Gaming Experience</div>
                <div class="security-badges">
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        SSL Secured
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-lock"></i>
                        256-bit Encryption
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-certificate"></i>
                        Licensed
                    </div>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" 
                                       class="form-control" 
                                       name="first_name" 
                                       placeholder="First Name"
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" 
                                       class="form-control" 
                                       name="last_name" 
                                       placeholder="Last Name"
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-at"></i>
                        </span>
                        <input type="text" 
                               class="form-control" 
                               name="username" 
                               placeholder="Username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" 
                               class="form-control" 
                               name="email" 
                               placeholder="Email Address"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               name="password" 
                               id="password"
                               placeholder="Password"
                               required>
                        <span class="input-group-text password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </span>
                    </div>
                    <div class="strength-meter" id="strength-meter"></div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               name="confirm_password" 
                               id="confirm_password"
                               placeholder="Confirm Password"
                               required>
                        <span class="input-group-text password-toggle" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye" id="confirm-password-icon"></i>
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-gift"></i>
                        </span>
                        <input type="text" 
                               class="form-control" 
                               name="referral_code" 
                               placeholder="Referral Code (Optional)"
                               value="<?php echo htmlspecialchars($_POST['referral_code'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and 
                        <a href="privacy.php" target="_blank">Privacy Policy</a>
                    </label>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                    <label class="form-check-label" for="newsletter">
                        Subscribe to newsletter for updates and promotions
                    </label>
                </div>
                
                <button type="submit" class="btn btn-register" id="registerBtn">
                    <i class="fas fa-crown me-2"></i>
                    <span id="btnText">Join CryptoLux Casino</span>
                    <i class="fas fa-spinner fa-spin d-none" id="loadingIcon"></i>
                </button>
            </form>
            
            <div class="register-links">
                <span style="color: #ccc;">Already have an account?</span>
                <a href="login.php">
                    <i class="fas fa-sign-in-alt me-1"></i>
                    Sign In
                </a>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php" style="color: #ccc; text-decoration: none;">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
    
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const iconId = fieldId === 'password' ? 'password-icon' : 'confirm-password-icon';
            const passwordIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }
        
        // Password strength meter
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthMeter = document.getElementById('strength-meter');
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthMeter.className = 'strength-meter';
            
            if (strength <= 1) {
                strengthMeter.classList.add('strength-weak');
            } else if (strength <= 2) {
                strengthMeter.classList.add('strength-medium');
            } else if (strength <= 3) {
                strengthMeter.classList.add('strength-strong');
            } else {
                strengthMeter.classList.add('strength-very-strong');
            }
        });
        
        // Enhanced form validation with visual feedback
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.getElementById('terms').checked;
            const registerBtn = document.getElementById('registerBtn');
            const btnText = document.getElementById('btnText');
            const loadingIcon = document.getElementById('loadingIcon');
            
            // Reset any previous error states
            document.querySelectorAll('.form-control').forEach(input => {
                input.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            });
            
            let hasErrors = false;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                document.getElementById('confirm_password').style.borderColor = '#dc3545';
                showAlert('Passwords do not match', 'danger');
                hasErrors = true;
            }
            
            if (!terms) {
                e.preventDefault();
                document.getElementById('terms').style.outline = '2px solid #dc3545';
                showAlert('Please agree to the Terms of Service', 'danger');
                hasErrors = true;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                document.getElementById('password').style.borderColor = '#dc3545';
                showAlert('Password must be at least 6 characters', 'danger');
                hasErrors = true;
            }
            
            if (!hasErrors) {
                // Show loading state
                registerBtn.disabled = true;
                btnText.textContent = 'Creating Account...';
                loadingIcon.classList.remove('d-none');
            }
        });
        
        // Real-time password matching
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    this.style.borderColor = '#28a745';
                } else {
                    this.style.borderColor = '#dc3545';
                }
            }
        });
        
        // Input focus effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
        
        // Custom alert function
        function showAlert(message, type) {
            // Remove existing alerts
            document.querySelectorAll('.alert').forEach(alert => {
                if (!alert.querySelector('.fas')) {
                    alert.remove();
                }
            });
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i>${message}`;
            
            const form = document.getElementById('registerForm');
            form.parentNode.insertBefore(alertDiv, form);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
        
        // Auto-focus on first name field with slight delay for better UX
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelector('input[name="first_name"]').focus();
            }, 500);
        });
        
        // Add typing effect for subtitle
        document.addEventListener('DOMContentLoaded', function() {
            const subtitle = document.querySelector('.subtitle');
            const text = subtitle.textContent;
            subtitle.textContent = '';
            
            let i = 0;
            const typeWriter = () => {
                if (i < text.length) {
                    subtitle.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50);
                }
            };
            
            setTimeout(typeWriter, 1000);
        });
    </script>
</body>
</html> 