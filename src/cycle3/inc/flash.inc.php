<?php
/**
 * Flash Messaging System
 * 
 * This file provides functions to set and display temporary messages
 * that persist across a single redirect (one page load only).
 * 
 * Message Types: success, error, warning, info
 * 
 * Usage:
 * 1. Include this file where needed
 * 2. Call setFlashMessage() to store a message
 * 3. Call displayFlashMessages() to show and clear messages
 * 4. Or use getFlashMessages() to retrieve messages for custom display
 */

/**
 * Set a flash message in the session
 * 
 * @param string $type The type of message (success, error, warning, info)
 * @param string $message The message content
 * @param bool $dismissible Whether the message can be dismissed (default: true)
 * @return void
 */
function setFlashMessage($type, $message, $dismissible = true) {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Validate message type
    $validTypes = ['success', 'error', 'warning', 'info'];
    if (!in_array($type, $validTypes)) {
        $type = 'info';
    }
    
    // Initialize flash messages array if not exists
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    
    // Add new flash message
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
        'dismissible' => $dismissible,
        'timestamp' => time()
    ];
}

/**
 * Get all flash messages and optionally clear them
 * 
 * @param bool $clear Whether to clear messages after retrieval (default: true)
 * @return array Array of flash messages
 */
function getFlashMessages($clear = true) {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $messages = $_SESSION['flash_messages'] ?? [];
    
    // Clear messages if requested
    if ($clear) {
        unset($_SESSION['flash_messages']);
    }
    
    return $messages;
}

/**
 * Check if there are any flash messages
 * 
 * @return bool True if messages exist, false otherwise
 */
function hasFlashMessages() {
    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return !empty($_SESSION['flash_messages']);
}

/**
 * Display all flash messages as HTML and clear them from session
 * 
 * @param string $containerClass Additional CSS classes for the container
 * @return void Echoes the HTML output
 */
function displayFlashMessages($containerClass = '') {
    $messages = getFlashMessages(true);
    
    if (empty($messages)) {
        return;
    }
    
    echo '<div class="flash-messages-container ' . htmlspecialchars($containerClass, ENT_QUOTES, 'UTF-8') . '">';
    
    foreach ($messages as $flash) {
        $type = $flash['type'];
        $message = $flash['message'];
        $dismissible = $flash['dismissible'];
        
        // Get icon for message type
        $icon = getFlashMessageIcon($type);
        
        echo '<div class="flash-message flash-message--' . $type . '" role="alert" aria-live="polite">';
        echo '<div class="flash-message__content">';
        echo '<span class="flash-message__icon">' . $icon . '</span>';
        echo '<span class="flash-message__text">' . $message . '</span>';
        echo '</div>';
        
        if ($dismissible) {
            echo '<button class="flash-message__close" aria-label="Dismiss message" onclick="this.parentElement.remove();">';
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
            echo '<line x1="18" y1="6" x2="6" y2="18"></line>';
            echo '<line x1="6" y1="6" x2="18" y2="18"></line>';
            echo '</svg>';
            echo '</button>';
        }
        
        echo '</div>';
    }
    
    echo '</div>';
    
    // Include inline styles and script
    outputFlashMessageStyles();
    outputFlashMessageScript();
}

/**
 * Get icon SVG for message type
 * 
 * @param string $type The message type
 * @return string SVG icon HTML
 */
function getFlashMessageIcon($type) {
    $icons = [
        'success' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
        'error' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>',
        'warning' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
        'info' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>'
    ];
    
    return $icons[$type] ?? $icons['info'];
}

/**
 * Output CSS styles for flash messages
 * 
 * @return void Echoes the style tag
 */
function outputFlashMessageStyles() {
    static $stylesOutputted = false;
    
    if ($stylesOutputted) {
        return;
    }
    
    echo '<style>
.flash-messages-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 400px;
    width: 100%;
}

.flash-message {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 16px;
    margin-bottom: 12px;
    border-radius: var(--radius, 8px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
    animation: slideInRight 0.3s ease-out;
    background: white;
    border-left: 4px solid;
}

.flash-message__content {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    flex: 1;
}

.flash-message__icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.flash-message__text {
    flex: 1;
    font-size: 14px;
    line-height: 1.5;
    color: var(--text, #111928);
}

.flash-message__close {
    flex-shrink: 0;
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    margin-left: 12px;
    color: inherit;
    opacity: 0.6;
    transition: opacity 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.flash-message__close:hover {
    opacity: 1;
}

/* Success variant */
.flash-message--success {
    border-left-color: #10b981;
    background-color: #f0fdf4;
}

.flash-message--success .flash-message__icon {
    color: #10b981;
}

/* Error variant */
.flash-message--error {
    border-left-color: var(--danger, #b40000);
    background-color: #fef2f2;
}

.flash-message--error .flash-message__icon {
    color: var(--danger, #b40000);
}

/* Warning variant */
.flash-message--warning {
    border-left-color: #f59e0b;
    background-color: #fffbeb;
}

.flash-message--warning .flash-message__icon {
    color: #f59e0b;
}

/* Info variant */
.flash-message--info {
    border-left-color: var(--primary, #324ED8);
    background-color: #eff6ff;
}

.flash-message--info .flash-message__icon {
    color: var(--primary, #324ED8);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .flash-messages-container {
        top: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
    }
}
</style>';
    
    $stylesOutputted = true;
}

/**
 * Output JavaScript for auto-dismiss functionality
 * 
 * @return void Echoes the script tag
 */
function outputFlashMessageScript() {
    static $scriptOutputted = false;
    
    if ($scriptOutputted) {
        return;
    }
    
    echo '<script>
(function() {
    // Auto-dismiss flash messages after 5 seconds
    const flashMessages = document.querySelectorAll(".flash-message");
    flashMessages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = "opacity 0.3s ease-out, transform 0.3s ease-out";
            message.style.opacity = "0";
            message.style.transform = "translateX(100%)";
            setTimeout(function() {
                message.remove();
            }, 300);
        }, 5000);
    });
})();
</script>';
    
    $scriptOutputted = true;
}

/**
 * Shorthand functions for common message types
 */

function setSuccessMessage($message, $dismissible = true) {
    setFlashMessage('success', $message, $dismissible);
}

function setErrorMessage($message, $dismissible = true) {
    setFlashMessage('error', $message, $dismissible);
}

function setWarningMessage($message, $dismissible = true) {
    setFlashMessage('warning', $message, $dismissible);
}

function setInfoMessage($message, $dismissible = true) {
    setFlashMessage('info', $message, $dismissible);
}

/**
 * Clear all flash messages without displaying them
 * 
 * @return void
 */
function clearFlashMessages() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    unset($_SESSION['flash_messages']);
}
//<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 2
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->