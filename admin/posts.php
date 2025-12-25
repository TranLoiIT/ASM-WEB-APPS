<?php
require "../config/database.php";
require "../includes/auth.php";
require_admin();

include "../includes/header.php";

/* =====================================================
|  DELETE POST
===================================================== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: posts.php");
    exit;
}

/* =====================================================
|  PAGING
===================================================== */
$limit = 10;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Tổng số posts
$totalStmt = $pdo->query("SELECT COUNT(*) FROM posts");
$totalPosts = (int)$totalStmt->fetchColumn();
$totalPages = ($totalPosts > 0) ? ceil($totalPosts / $limit) : 1;

// Lấy posts theo trang
$stmt = $pdo->prepare("
    SELECT posts.*, users.fullname
    FROM posts
    JOIN users ON users.id = posts.user_id
    ORDER BY posts.id DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<!-- HEADER + BACK -->
<div class="d-flex align-items-center mb-4">
    <a href="/blog/admin/index.php" class="btn btn-secondary me-3">
        ← Back
    </a>
    <h3 class="fw-bold mb-0">📄 Manage Posts</h3>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Views</th>
                    <th width="220">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $p): ?>
                    <tr>
                        <td><?= e($p['title']) ?></td>
                        <td><?= e($p['fullname']) ?></td>
                        <td><?= $p['views'] ?></td>
                        <td>
                            <a href="/blog/posts/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">
                                View
                            </a>

                            <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this post?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($posts) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No posts found
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- PAGINATION -->
<?php if ($totalPages > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
