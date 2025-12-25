<?php
    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/auth.php";
    require_once __DIR__ . "/functions.php";

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .navbar {
            box-shadow: 0 2px 15px rgba(0,0,0,.1);
        }
        .card {
            border-radius: 15px;
            border: 0;
            box-shadow: 0 10px 25px rgba(0,0,0,.05);
        }
        .btn {
            border-radius: 30px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/blog/index.php">MyBlog</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/blog/index.php">Home</a>
                </li>

                <?php if ($user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/blog/posts/create.php">✍ Write</a>
                    </li>
                <?php endif; ?>

                <?php if ($user && $user['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="/blog/admin/index.php">Admin</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <?php if ($user): ?>
                    <span class="text-white me-3">
                        👤 <?= htmlspecialchars($user['fullname']) ?>
                    </span>
                    <a href="/blog/auth/logout.php" class="btn btn-sm btn-danger">Logout</a>
                <?php else: ?>
                    <a href="/blog/auth/login.php" class="btn btn-sm btn-outline-light me-2">Login</a>
                    <a href="/blog/auth/register.php" class="btn btn-sm btn-warning">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">
