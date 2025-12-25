<?php
include "../includes/header.php";
require_login();

$id = (int)($_GET['id'] ?? 0);

/* Lấy bài viết */
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found");
}

/* Kiểm tra quyền */
if ($post['user_id'] != user()['id'] && !is_admin()) {
    die("403 Forbidden");
}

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
            UPDATE posts
            SET title=?, slug=?, content=?, excerpt=?, category=?, tags=?
            WHERE id=?
        ");

        $stmt->execute([
            $title,
            $slug,
            $content,
            $excerpt,
            $category,
            $tags,
            $id
        ]);

        header("Location: view.php?id=" . $id);
        exit;
    }
}
?>

<div class="container">

    <div class="d-flex align-items-center mb-4">
        <a href="view.php?id=<?= $id ?>" class="btn btn-secondary me-3">
            ← Back
        </a>
        <h3 class="fw-bold mb-0">✏️ Edit Post</h3>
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
                           value="<?= e($_POST['title'] ?? $post['title']) ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <input name="category" class="form-control"
                               value="<?= e($_POST['category'] ?? $post['category']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tags</label>
                        <input name="tags" class="form-control"
                               value="<?= e($_POST['tags'] ?? $post['tags']) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="10" class="form-control" required><?= e($_POST['content'] ?? $post['content']) ?></textarea>
                </div>

                <button class="btn btn-warning">
                    💾 Update Post
                </button>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
