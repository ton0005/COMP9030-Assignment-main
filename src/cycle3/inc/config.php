<?php

if (!defined('BASE_URL')) {
    if (getenv('CODESPACES') === 'true' || getenv('MYSQL_HOST')) {
        // CODESPACE
        define('BASE_URL', '/cycle3');
    } else {
        // LOCALHOST
        define('BASE_URL', '/COMP9030-Assignment/src/cycle3');
    }
}

function url($path) {
    $path = ltrim($path, '/');
    return BASE_URL . '/' . $path;
}

function baseTag() {
    echo '<base href="' . BASE_URL . '/">';
}

function jsConfig() {
    echo '<script>window.APP_CONFIG = { BASE_URL: "' . htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') . '" };</script>';
}
