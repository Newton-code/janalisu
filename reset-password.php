<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';
$error = '';
$success = '';
$token_valid = false;
$user_data = null;

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = 'Invalid reset link. Please request a new password reset.';
} else {
    try {
        $pdo = getDBConnection();
        
        // Check if token exists and is valid in admins table
        $stmt = $pdo->prepare("SELECT id, email, full_name, 'admin' as user_type FROM admins WHERE reset_token = ? AND reset_token_expires > NOW() AND status = 'active'");
        $stmt->execute([$token]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            $user_data = $admin;
            $token_valid = true;
        } else {
            // Check if token exists and is valid in employees table
            $stmt = $pdo->prepare("SELECT employee_id as id, email, CONCAT(first_name, ' ', last_name) as full_name, 'employee' as user_type FROM employees WHERE reset_token = ? AND reset_token_expires > NOW() AND status = 'Active'");
            $stmt->execute([$token]);
            $employee = $stmt->fetch();
            
            if ($employee) {
                $user_data = $employee;
                $token_valid = true;
            } else {
                $error = 'Invalid or expired reset link. Please request a new password reset.';
            }
        }
        
    } catch (PDOException $e) {
        error_log("Reset password token validation error: " . $e->getMessage());
        $error = 'An error occurred. Please try again later.';
    }
}

// Handle password reset form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token_valid && $user_data) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($new_password)) {
        $error = 'Please enter a new password.';
    } elseif (strlen($new_password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $new_password)) {
        $error = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password and clear reset token
            if ($user_data['user_type'] === 'admin') {
                $stmt = $pdo->prepare("UPDATE admins SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
            } else {
                $stmt = $pdo->prepare("UPDATE employees SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE employee_id = ?");
            }
            
            $stmt->execute([$hashed_password, $user_data['id']]);
            
            if ($stmt->rowCount() > 0) {
                $success = 'Your password has been successfully reset. You can now log in with your new password.';
                $token_valid = false; // Prevent further password resets with this token
                
                // Optional: Send confirmation email
                $subject = "Password Reset Successful";
                $message = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h1>Password Reset Successful</h1>
                        </div>
                        <div class='content'>
                            <p>Hello " . htmlspecialchars($user_data['full_name']) . ",</p>
                            <p>Your password has been successfully reset. You can now log in to your account using your new password.</p>
                            <p>If you didn't make this change, please contact support immediately.</p>
                            <p>For security reasons, we recommend that you:</p>
                            <ul>
                                <li>Use a unique password that you don't use elsewhere</li>
                                <li>Keep your password confidential</li>
                                <li>Log out of shared devices after use</li>
                            </ul>
                        </div>
                        <div class='footer'>
                            <p>This is an automated message, please do not reply to this email.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: noreply@janalisu.co.ke" . "\r\n";
                
                mail($user_data['email'], $subject, $message, $headers);
                
            } else {
                $error = 'Failed to reset password. Please try again.';
            }
            
        } catch (PDOException $e) {
            error_log("Reset password update error: " . $e->getMessage());
            $error = 'An error occurred while resetting your password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-50px, -50px) rotate(360deg); }
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .reset-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.2);
        }

        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .reset-header .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            font-weight: bold;
        }

        .reset-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .reset-header p {
            color: #666;
            font-size: 16px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e1e1e1;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(249, 249, 249, 0.8);
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-2px);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 18px;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        .password-requirements {
            background: rgba(249, 249, 249, 0.9);
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            font-size: 13px;
        }

        .password-requirements h4 {
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .password-requirements ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .password-requirements li {
            color: #666;
            margin-bottom: 4px;
            padding-left: 20px;
            position: relative;
        }

        .password-requirements li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #667eea;
        }

        .password-requirements li.valid {
            color: #28a745;
        }

        .password-requirements li.valid::before {
            content: '✓';
            color: #28a745;
            font-weight: bold;
        }

        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover:not(:disabled)::before {
            left: 100%;
        }

        .btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn:active:not(:disabled) {
            transform: translateY(-1px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: currentColor;
        }

        .alert-error {
            background: rgba(255, 238, 238, 0.9);
            color: #c33;
            border: 1px solid rgba(255, 204, 204, 0.5);
        }

        .alert-success {
            background: rgba(238, 255, 238, 0.9);
            color: #3c3;
            border: 1px solid rgba(204, 255, 204, 0.5);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(238, 238, 238, 0.5);
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #764ba2;
            transition: width 0.3s ease;
        }

        .login-link a:hover::after {
            width: 100%;
        }

        .login-link a:hover {
            color: #764ba2;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 30px 20px;
                margin: 10px;
                border-radius: 15px;
            }
            
            .reset-header h1 {
                font-size: 24px;
            }
            
            .form-group input {
                padding: 12px 40px 12px 15px;
            }
            
            .btn {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <div class="logo">🔐</div>
            <h1>Reset Password</h1>
            <?php if ($token_valid && $user_data): ?>
                <p>Hello <?php echo htmlspecialchars($user_data['full_name']); ?>! Enter your new password below.</p>
            <?php else: ?>
                <p>Reset your account password</p>
            <?php endif; ?>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($token_valid && $user_data && !$success): ?>
            <form method="POST" action="" id="resetForm">
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <span class="password-toggle" onclick="togglePassword('new_password')">👁️</span>
                    <div class="password-requirements">
                        <h4>Password Requirements:</h4>
                        <ul id="password-requirements">
                            <li id="req-length">At least 8 characters long</li>
                            <li id="req-upper">Contains uppercase letter</li>
                            <li id="req-lower">Contains lowercase letter</li>
                            <li id="req-number">Contains a number</li>
                            <li id="req-special">Contains special character (@$!%*?&)</li>
                        </ul>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <span class="password-toggle" onclick="togglePassword('confirm_password')">👁️</span>
                </div>

                <button type="submit" class="btn" id="resetBtn">Reset Password</button>
            </form>
        <?php endif; ?>

        <div class="login-link">
            <a href="login.php">← Back to Login</a>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                toggle.textContent = '🙈';
            } else {
                field.type = 'password';
                toggle.textContent = '👁️';
            }
        }

        // Password validation
        document.getElementById('new_password')?.addEventListener('input', function() {
            const password = this.value;
            const requirements = {
                'req-length': password.length >= 8,
                'req-upper': /[A-Z]/.test(password),
                'req-lower': /[a-z]/.test(password),
                'req-number': /\d/.test(password),
                'req-special': /[@$!%*?&]/.test(password)
            };

            for (const [reqId, isValid] of Object.entries(requirements)) {
                const element = document.getElementById(reqId);
                if (element) {
                    element.classList.toggle('valid', isValid);
                }
            }

            validateForm();
        });

        document.getElementById('confirm_password')?.addEventListener('input', validateForm);

        function validateForm() {
            const newPassword = document.getElementById('new_password')?.value || '';
            const confirmPassword = document.getElementById('confirm_password')?.value || '';
            const submitBtn = document.getElementById('resetBtn');
            
            const isValidPassword = newPassword.length >= 8 && 
                                  /[A-Z]/.test(newPassword) && 
                                  /[a-z]/.test(newPassword) && 
                                  /\d/.test(newPassword) && 
                                  /[@$!%*?&]/.test(newPassword);
            
            const passwordsMatch = newPassword === confirmPassword && confirmPassword !== '';
            
            if (submitBtn) {
                submitBtn.disabled = !(isValidPassword && passwordsMatch);
            }
        }

        // Auto-focus on password field
        document.getElementById('new_password')?.focus();
    </script>
</body>
</html>