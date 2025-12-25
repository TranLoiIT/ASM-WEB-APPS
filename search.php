<?php
include "includes/header.php";

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;
$posts = [];
$total = 0;

if ($q) {
    // Đếm tổng kết quả
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE ? OR tags LIKE ?");
    $countStmt->execute(["%$q%", "%$q%"]);
    $total = (int)$countStmt->fetchColumn();

    // Lấy dữ liệu theo trang
    $stmt = $pdo->prepare("
        SELECT posts.*, users.fullname
        FROM posts
        JOIN users ON users.id = posts.user_id
        WHERE posts.title LIKE ? OR posts.tags LIKE ?
        ORDER BY posts.id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute(["%$q%", "%$q%"]);
    $posts = $stmt->fetchAll();
}
?>

<div class="container my-4">
    <form class="mb-4" method="get">
        <input class="form-control" name="q" placeholder="Search posts..." value="<?= e($q) ?>">
    </form>

    <?php if(!$q): ?>
        <p class="text-muted">Enter a keyword to search posts.</p>
    <?php elseif(!$posts): ?>
        <p class="text-muted">No posts found for "<?= e($q) ?>"</p>
    <?php else: ?>
        <div class="row">
        <?php foreach($posts as $p): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= e($p['title']) ?></h5>
                        <p class="text-muted flex-grow-1"><?= excerpt(strip_tags($p['content'])) ?></p>
                        <div class="d-flex justify-content-between text-muted mb-2">
                            <small>👤 <?= e($p['fullname']) ?></small>
                            <small>👁 <?= $p['views'] ?></small>
                        </div>
                        <a href="/blog/posts/view.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm mt-auto">Read More</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if($total > $limit):
            $totalPages = ceil($total / $limit); ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for($i=1; $i<=$totalPages; $i++): ?>
                        <li class="page-item <?= $i==$page?'active':'' ?>">
                            <a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
