<?php
/**
 * CSRF (Cross-Site Request Forgery) Protection
 * 
 * This file provides functions to generate and validate CSRF tokens
 * to protect forms from Cross-Site Request Forgery attacks.
 * 
 * Usage:
 * 1. Include this file at the top of pages with forms
 * 2. Call generateCSRFToken() to create/get a token
 * 3. Add the token as a hidden field in forms
 * 4. Call validateCSRFToken() to verify the token on form submission
 */

/**
 * Generate a CSRF token and store it in the session
 * 
 * @return string The CSRF token
 */
function generateCSRFToken() {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Generate a new token if one doesn't exist or regenerate periodically
    if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    } else {
        // Regenerate token every 1 hour for added security
        $tokenAge = time() - $_SESSION['csrf_token_time'];
        if ($tokenAge > 3600) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token from POST request
 * 
 * @param string|null $token The token to validate (defaults to $_POST['csrf_token'])
 * @return bool True if token is valid, false otherwise
 */
function validateCSRFToken($token = null) {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Get token from POST if not provided
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? '';
    }
    
    // Check if token exists in session
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    
    // Validate token using hash_equals to prevent timing attacks
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    
    // Check token age (expire after 2 hours)
    if (isset($_SESSION['csrf_token_time'])) {
        $tokenAge = time() - $_SESSION['csrf_token_time'];
        if ($tokenAge > 7200) {
            unset($_SESSION['csrf_token']);
            unset($_SESSION['csrf_token_time']);
            return false;
        }
    }
    
    return true;
}

/**
 * Output a hidden CSRF token field for forms
 * 
 * @return void Echoes the hidden input field
 */
function csrfTokenField() {
    $token = generateCSRFToken();
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Get CSRF token as meta tag (for AJAX requests)
 * 
 * @return void Echoes the meta tag
 */
function csrfMetaTag() {
    $token = generateCSRFToken();
    echo '<meta name="csrf-token" content="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Validate CSRF token and terminate with error if invalid
 * 
 * @param string|null $token The token to validate (defaults to $_POST['csrf_token'])
 * @param bool $returnJSON Whether to return JSON error response (for AJAX)
 * @return void Exits script if token is invalid
 */
function requireValidCSRFToken($token = null, $returnJSON = false) {
    if (!validateCSRFToken($token)) {
        if ($returnJSON) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'error' => 'Invalid or expired security token. Please refresh the page and try again.'
            ]);
        } else {
            http_response_code(403);
            echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Error</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        .error-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 500px;
            text-align: center;
        }
        h1 {
            color: #d32f2f;
            margin-bottom: 1rem;
        }
        p {
            color: #666;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 1.5rem;
            background-color: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>Security Error</h1>
        <p>Invalid or expired security token. This may happen if you left the page open too long or submitted the form multiple times.</p>
        <p>Please go back and try again.</p>
        <a href="javascript:history.back()" class="btn">Go Back</a>
    </div>
</body>
</html>';
        }
        exit;
    }
}

/**
 * Regenerate CSRF token (useful after successful form submission)
 * 
 * @return string The new CSRF token
 */
function regenerateCSRFToken() {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['csrf_token_time'] = time();
    
    return $_SESSION['csrf_token'];
}

/**
 * Remove CSRF token from session (useful on logout)
 * 
 * @return void
 */
function clearCSRFToken() {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    unset($_SESSION['csrf_token']);
    unset($_SESSION['csrf_token_time']);
}

//<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 2
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->
