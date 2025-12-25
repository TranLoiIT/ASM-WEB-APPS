<?php

// Kiểm tra đã login chưa
function is_login() {
    return isset($_SESSION['user']);
}

// Lấy user hiện tại
function user() {
    return $_SESSION['user'] ?? null;
}

// Kiểm tra admin
function is_admin() {
    return is_login() && $_SESSION['user']['role'] === 'admin';
}

// Bắt buộc phải login
function require_login() {
    if (!is_login()) {
        header("Location: /blog/auth/login.php");
        exit;
    }
}

// Bắt buộc phải là admin
function require_admin() {
    if (!is_admin()) {
        header("Location: /blog/index.php");
        exit;
    }
}
