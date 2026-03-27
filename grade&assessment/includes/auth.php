<?php
/**
 * Authentication & Session Management
 */

session_start();

// Hardcoded user credentials
$VALID_CREDENTIALS = [
    'teacher@test.com' => ['password' => '1234', 'role' => 'teacher', 'name' => 'Prof. James Teacher'],
    'registrar@test.com' => ['password' => '1234', 'role' => 'registrar', 'name' => 'Dr. Rachel Registrar'],
    'abalos@student.com' => ['password' => '1234', 'role' => 'student', 'name' => 'Abalos, Aaron', 'student_id' => 'STU-00001', 'section' => 'BSIT 30001'],
    'abercrombie@student.com' => ['password' => '1234', 'role' => 'student', 'name' => 'Abercrombie, Bob', 'student_id' => 'STU-00002', 'section' => 'BSIT 30001'],
    'acosta@student.com' => ['password' => '1234', 'role' => 'student', 'name' => 'Acosta, Carlos', 'student_id' => 'STU-00003', 'section' => 'BSIT 30001']
];

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Get current logged-in user
 */
function getCurrentUser() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get current user name
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? 'User';
}

/**
 * Authenticate user
 */
function authenticateUser($email, $password) {
    global $VALID_CREDENTIALS;
    
    if (array_key_exists($email, $VALID_CREDENTIALS)) {
        $user = $VALID_CREDENTIALS[$email];
        if ($user['password'] === $password) {
            $_SESSION['user_id'] = $email;
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];
            // Store additional student info if student
            if ($user['role'] === 'student') {
                $_SESSION['student_id'] = $user['student_id'] ?? null;
                $_SESSION['section'] = $user['section'] ?? null;
            }
            return true;
        }
    }
    return false;
}

/**
 * Logout user
 */
function logoutUser() {
    session_destroy();
    header('Location: index.php');
    exit;
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    requireLogin();
    if (getCurrentRole() !== $role) {
        header('Location: dashboard.php');
        exit;
    }
}

?>
