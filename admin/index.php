<?php
include "../includes/header.php";
require_admin();

// Statistics
$posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
?>


<h2 class="mb-4 fw-bold">👑 Admin Dashboard</h2>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white text-center">
            <div class="card-body">
                <h1 class="fw-bold"><?= $posts ?></h1>
                <p class="mb-0">Posts</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white text-center">
            <div class="card-body">
                <h1 class="fw-bold"><?= $users ?></h1>
                <p class="mb-0">Users</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-danger text-white text-center">
            <div class="card-body">
                <h1 class="fw-bold"><?= $comments ?></h1>
                <p class="mb-0">Comments</p>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<div class="d-flex gap-3">
    <a href="posts.php" class="btn btn-dark px-4">📄 Manage Posts</a>
    <a href="users.php" class="btn btn-dark px-4">👤 Manage Users</a>
    <a href="comments.php" class="btn btn-dark px-4">💬 Manage Comments</a>
</div>

<?php include "../includes/footer.php"; ?>
