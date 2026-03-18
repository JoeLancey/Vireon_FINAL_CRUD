<?php
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . resolveRoot() . 'auth/login.php');
        exit;
    }
}

function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . resolveRoot() . 'auth/login.php');
        exit;
    }
}

function isAdmin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function resolveRoot(): string {
    $docRoot  = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
    $projRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');
    return substr($projRoot, strlen($docRoot)) . '/';
}
