<?php
include "../includes/header.php";
require_admin();

/* =====================================================
|  DELETE COMMENT
===================================================== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete']; // cast int chống SQL Injection
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: comments.php");
    exit;
}

/* =====================================================
|  PAGING
===================================================== */
$limit = 10;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Tổng số comment
$totalStmt = $pdo->query("SELECT COUNT(*) FROM comments");
$totalComments = (int)$totalStmt->fetchColumn();
$totalPages = ($totalComments > 0) ? ceil($totalComments / $limit) : 1;

// Lấy comments theo trang
$stmt = $pdo->prepare("
    SELECT comments.*, posts.title
    FROM comments
    JOIN posts ON posts.id = comments.post_id
    ORDER BY comments.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$comments = $stmt->fetchAll();
?>

<div class="container">

    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="/blog/admin/index.php" class="btn btn-secondary me-3">
            ← Back
        </a>
        <h3 class="fw-bold mb-0">💬 Manage Comments</h3>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Post</th>
                        <th>Name</th>
                        <th>Comment</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($comments) === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                💬 No comments found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($comments as $c): ?>
                            <tr>
                                <td><?= e($c['title']) ?></td>
                                <td>
                                    <?= e($c['name']) ?>
                                    <?php if($c['user_id']): ?>
                                        <span class="badge bg-info ms-1">User</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary ms-1">Guest</span>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width: 400px;">
                                    <?= nl2br(e($c['content'])) ?>
                                </td>
                                <td>
                                    <a href="?delete=<?= $c['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this comment?')">
                                       🗑 Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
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

</div>

<?php include "../includes/footer.php"; ?>
