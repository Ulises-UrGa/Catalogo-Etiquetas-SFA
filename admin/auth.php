<?php
// admin/auth.php — Gestión de sesión admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . getLoginUrl());
        exit;
    }
}

function getLoginUrl(): string {
    $base = str_contains($_SERVER['SCRIPT_NAME'], '/admin/') ? '' : 'admin/';
    return $base . 'login.php';
}

function adminLogout(): void {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

function currentAdmin(): array {
    return [
        'id'      => $_SESSION['admin_id']      ?? 0,
        'nombre'  => $_SESSION['admin_nombre']  ?? 'Admin',
        'usuario' => $_SESSION['admin_usuario'] ?? '',
    ];
}