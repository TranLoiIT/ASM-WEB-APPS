<?php
include "includes/header.php";

// Lấy params
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$start = ($page - 1) * $limit;

// Build WHERE và params cho positional
$where = [];
$params = [];

if ($q !== '') {
    $where[] = "(posts.title LIKE ? OR posts.tags LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

if ($category !== '') {
    $where[] = "posts.category = ?";
    $params[] = $category;
}

$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

// Tổng số bản ghi (dùng cùng WHERE)
$countSql = "SELECT COUNT(*) FROM posts $whereSql";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();

// Lấy posts với LIMIT
$sql = "
SELECT posts.*, users.fullname
FROM posts
JOIN users ON users.id = posts.user_id
$whereSql
ORDER BY posts.id DESC
LIMIT ?, ?
";
$paramsWithLimit = array_merge($params, [$start, $limit]);
$stmt = $pdo->prepare($sql);
$stmt->execute($paramsWithLimit);
$posts = $stmt->fetchAll();
?>

<!-- Search form -->
<form class="mb-4 d-flex" method="get">
    <input type="text" name="q" class="form-control me-2" placeholder="Search..." value="<?= e($q) ?>">
    <input type="text" name="category" class="form-control me-2" placeholder="Category" value="<?= e($category) ?>">
    <button class="btn btn-primary">Search</button>
</form>

<?php if (!$posts): ?>
    <div class="alert alert-warning text-center">No posts found</div>
<?php else: ?>
    <div class="row">
    <?php foreach ($posts as $p): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h4><?= e($p['title']) ?></h4>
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
    <?php if ($total > $limit): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php
            $totalPages = ceil($total / $limit);
            for ($i = 1; $i <= $totalPages; $i++):
                $linkParams = [];
                if ($q !== '') $linkParams['q'] = $q;
                if ($category !== '') $linkParams['category'] = $category;
                $linkParams['page'] = $i;
                $link = '?' . http_build_query($linkParams);
            ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $link ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
