<?php
include "../includes/header.php";
require_login();

$error = "";

/* Handle submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $tags = trim($_POST['tags']);
    $content = clean_html($_POST['content']);

    if ($title == "" || $content == "") {
        $error = "Title and content are required";
    } else {
        $slug = slugify($title);
        $excerpt = excerpt($content);

        $stmt = $pdo->prepare("
            INSERT INTO posts(title, slug, content, excerpt, user_id, category, tags)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $title,
            $slug,
            $content,
            $excerpt,
            user()['id'],
            $category,
            $tags
        ]);

        header("Location: /blog/index.php");
        exit;
    }
}
?>

<div class="container">

    <div class="d-flex align-items-center mb-4">
        <a href="/blog/index.php" class="btn btn-secondary me-3">← Back</a>
        <h3 class="fw-bold mb-0">✍️ Create New Post</h3>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" class="form-control" required
                           value="<?= e($_POST['title'] ?? '') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <input name="category" class="form-control"
                               value="<?= e($_POST['category'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tags (comma separated)</label>
                        <input name="tags" class="form-control"
                               value="<?= e($_POST['tags'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="10" class="form-control" required><?= e($_POST['content'] ?? '') ?></textarea>
                </div>

                <button class="btn btn-primary">
                    🚀 Publish Post
                </button>

            </f
