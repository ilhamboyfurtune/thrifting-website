<?php
// FILE: admin/csrf.php
// Proteksi CSRF (Cross-Site Request Forgery)

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Get CSRF field for form
 * @return string
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Get CSRF meta tag for AJAX
 * @return string
 */
function csrf_meta() {
    return '<meta name="csrf-token" content="' . generateCSRFToken() . '">';
}

/**
 * Verify CSRF from AJAX request
 * @return bool
 */
function verifyCSRFAjax() {
    $headers = getallheaders();
    $token = $headers['X-CSRF-Token'] ?? '';
    return verifyCSRFToken($token);
}
?>