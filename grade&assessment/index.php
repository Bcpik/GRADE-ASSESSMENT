<?php
require_once 'includes/auth.php';

// If already logged in, redirect to main page
if (isLoggedIn()) {
    header('Location: main.php');
    exit;
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required';
    } else if (authenticateUser($email, $password)) {
        header('Location: main.php');
        exit;
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades & Assessment - Login</title>
    <link rel="stylesheet" href="css/font-awesome-local.css">
    <link rel="stylesheet" href="css/enhanced-style.css">
    <style>
        .login-demo-info {
            margin-top: 2rem;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary-light) 0%, rgba(220, 252, 231, 0.5) 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
        }
        
        .login-demo-info h4 {
            color: var(--primary-dark);
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .demo-account {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.8125rem;
        }
        
        .demo-account strong {
            color: var(--primary);
            font-weight: 600;
        }
        
        .demo-account .role {
            background: var(--primary-light);
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            color: var(--primary-dark);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            
            <h2>Grade Portal</h2>
            <p>Grades & Assessment Management System</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-arrow-right-to-bracket"></i> Sign In
                </button>
            </form>
        </div>
    </div>
</body>
</html>
