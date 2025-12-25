<?php
include "../includes/header.php";

/* =====================================================
|  INIT
===================================================== */
$id = (int)($_GET['id'] ?? 0);

/* =====================================================
|  DELETE COMMENT (OWNER / ADMIN)
===================================================== */
if (isset($_GET['del_comment'])) {
    $cid = (int)$_GET['del_comment'];

    $stmt = $pdo->prepare("SELECT * FROM comments WHERE id = ?");
    $stmt->execute([$cid]);
    $comment = $stmt->fetch();

    if ($comment && is_login()) {
        if ($comment['user_id'] == user()['id'] || is_admin()) {
            $pdo->prepare("DELETE FROM comments WHERE id = ? OR parent_id = ?")->execute([$cid, $cid]);
        }
    }

    header("Location: view.php?id=" . $id);
    exit;
}

/* =====================================================
|  ADD COMMENT / REPLY
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = trim($_POST['content'] ?? '');
    $parent  = (int)($_POST['parent_id'] ?? 0);

    if ($content !== '') {
        // Xử lý tối đa 3 cấp
        if ($parent !== 0) {
            $p = $pdo->prepare("SELECT parent_id FROM comments WHERE id = ?");
            $p->execute([$parent]);
            $row = $p->fetch();
            if ($row && $row['parent_id'] != 0) {
                $gp = $pdo->prepare("SELECT parent_id FROM comments WHERE id = ?");
                $gp->execute([$row['parent_id']]);
                $gprow = $gp->fetch();
                if ($gprow && $gprow['parent_id'] != 0) {
                    $parent = $row['parent_id'];
                }
            }
        }

        $pdo->prepare("
            INSERT INTO comments (post_id, parent_id, name, email, content, user_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ")->execute([
            $id,
            $parent,
            is_login() ? user()['fullname'] : trim($_POST['name']),
            is_login() ? user()['email'] : trim($_POST['email']),
            clean_html($content),
            is_login() ? user()['id'] : null
        ]);

        // Reload page để cập nhật comment/reply
        header("Location: view.php?id={$id}");
        exit;
    }
}

/* =====================================================
|  UPDATE VIEW COUNT
===================================================== */
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

/* =====================================================
|  LOAD POST
===================================================== */
$stmt = $pdo->prepare("
    SELECT posts.*, users.fullname
    FROM posts
    JOIN users ON users.id = posts.user_id
    WHERE posts.id = ?
");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) die("Post not found");

/* =====================================================
|  COMMENT PAGINATION (PARENT ONLY)
===================================================== */
$limit  = 10;
$page   = max(1, (int)($_GET['cpage'] ?? 1));
$offset = ($page - 1) * $limit;

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ? AND parent_id = 0");
$totalStmt->execute([$id]);
$totalParents = (int)$totalStmt->fetchColumn();
$totalPages   = ($totalParents > 0) ? ceil($totalParents / $limit) : 1;

/* =====================================================
|  COUNT ALL REPLIES (ĐỆ QUY 3 CẤP)
===================================================== */
function countAllReplies($commentId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM comments WHERE parent_id = ?");
    $stmt->execute([$commentId]);
    $total = 0;
    while($r = $stmt->fetch()){
        $total += 1; // direct reply
        $total += countAllReplies($r['id']); // indirect replies
    }
    return $total;
}

/* =====================================================
|  SHOW REPLIES (RECURSIVE 3 CẤP)
===================================================== */
function showReplies(int $parentId, int $depth = 1): void
{
    global $pdo, $id;
    if ($depth > 3) return;

    $stmt = $pdo->prepare("SELECT * FROM comments WHERE parent_id = ? ORDER BY id ASC");
    $stmt->execute([$parentId]);

    while ($r = $stmt->fetch()):
        $margin = $depth * 20;
        $totalReplies = countAllReplies($r['id']);

        $parentText = null;
        if ($r['parent_id'] != 0) {
            $stmtParent = $pdo->prepare("SELECT name, content FROM comments WHERE id = ?");
            $stmtParent->execute([$r['parent_id']]);
            $parentText = $stmtParent->fetch();
        }
?>
        <div class="border-start ps-3 mt-2 comment-reply" style="margin-left: <?= $margin ?>px">
            <strong><?= e($r['name']) ?></strong>
            <?php if (is_login() && ($r['user_id'] == user()['id'] || is_admin())): ?>
                <a href="?id=<?= $id ?>&del_comment=<?= $r['id'] ?>" class="text-danger ms-2" onclick="return confirm('Delete this reply?')">🗑</a>
            <?php endif; ?>
            <?php if ($parentText): ?>
                <div class="small text-muted mb-1">↪ Reply to <?= e($parentText['name']) ?>: <?= e($parentText['content']) ?></div>
            <?php endif; ?>
            <p class="mb-1"><?= nl2br(e($r['content'])) ?></p>

            <div class="small mb-2">
                <a href="javascript:void(0)" onclick="toggleReplyForm(<?= $r['id'] ?>)">↩ Reply</a>
                <?php if ($totalReplies > 0): ?>
                    <span class="mx-2">•</span>
                    <a href="javascript:void(0)" onclick="toggleReplies(<?= $r['id'] ?>)">💬 View <?= $totalReplies ?> replies</a>
                <?php endif; ?>
            </div>

            <div id="replyForm<?= $r['id'] ?>" class="mt-2" style="display:none">
                <form method="post">
                    <input type="hidden" name="parent_id" value="<?= $r['id'] ?>">
                    <?php if (!is_login()): ?>
                        <input class="form-control mb-2" name="name" placeholder="Your name" required>
                        <input class="form-control mb-2" name="email" placeholder="Your email" required>
                    <?php endif; ?>
                    <textarea name="content" class="form-control mb-2" placeholder="Write a reply..." required></textarea>
                    <button class="btn btn-sm btn-primary">Send</button>
                </form>
            </div>

            <div id="replies<?= $r['id'] ?>" class="mt-3" style="display:none">
                <?php showReplies($r['id'], $depth + 1); ?>
            </div>
        </div>
<?php
    endwhile;
}
?>

<style>
.comment-parent-content {
    max-height: 150px;
    overflow-y: auto;
    padding-right: 5px;
}
.comment-reply {}
</style>

<!-- BACK + HEADER -->
<div class="container mb-3 d-flex align-items-center gap-3">
    <button id="backBtn" class="btn btn-secondary btn-sm">← Back</button>
    <h2 class="fw-bold mb-0"><?= e($post['title']) ?></h2>
</div>

<p class="text-muted">By <?= e($post['fullname']) ?> | 👁 <?= $post['views'] ?></p>

<?php if (is_login() && (user()['id'] == $post['user_id'] || is_admin())): ?>
    <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
    <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">🗑 Delete</a>
<?php endif; ?>

<div class="card my-4 shadow-sm">
    <div class="card-body"><?= $post['content'] ?></div>
</div>

<h5 class="fw-bold">💬 Comments</h5>
<div class="card mb-4">
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="parent_id" value="0">
            <?php if (!is_login()): ?>
                <input class="form-control mb-2" name="name" placeholder="Your name" required>
                <input class="form-control mb-2" name="email" placeholder="Your email" required>
            <?php endif; ?>
            <textarea class="form-control mb-2" name="content" placeholder="Write a comment..." required></textarea>
            <button class="btn btn-primary">Post Comment</button>
        </form>
    </div>
</div>

<div class="comments-container">
<?php
$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND parent_id = 0 ORDER BY id DESC LIMIT $offset, $limit");
$stmt->execute([$id]);

while ($c = $stmt->fetch()):
    $totalReplies = countAllReplies($c['id']);
?>
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <strong><?= e($c['name']) ?></strong>
                <?php if (is_login() && ($c['user_id'] == user()['id'] || is_admin())): ?>
                    <a href="?id=<?= $id ?>&del_comment=<?= $c['id'] ?>" class="text-danger" onclick="return confirm('Delete this comment?')">🗑</a>
                <?php endif; ?>
            </div>

            <p class="mt-2 comment-parent-content"><?= nl2br(e($c['content'])) ?></p>

            <div class="small mt-2">
                <a href="javascript:void(0)" onclick="toggleReplyForm(<?= $c['id'] ?>)">↩ Reply</a>
                <?php if ($totalReplies > 0): ?>
                    <span class="mx-2">•</span>
                    <a href="javascript:void(0)" onclick="toggleReplies(<?= $c['id'] ?>)">💬 View <?= $totalReplies ?> replies</a>
                <?php endif; ?>
            </div>

            <div id="replyForm<?= $c['id'] ?>" class="mt-2" style="display:none">
                <form method="post">
                    <input type="hidden" name="parent_id" value="<?= $c['id'] ?>">
                    <?php if (!is_login()): ?>
                        <input class="form-control mb-2" name="name" placeholder="Your name" required>
                        <input class="form-control mb-2" name="email" placeholder="Your email" required>
                    <?php endif; ?>
                    <textarea name="content" class="form-control mb-2" placeholder="Write a reply..." required></textarea>
                    <button class="btn btn-sm btn-primary">Send</button>
                </form>
            </div>

            <div id="replies<?= $c['id'] ?>" class="mt-3" style="display:none">
                <?php showReplies($c['id']); ?>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?id=<?= $id ?>&cpage=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
function toggleReplies(id){
    const el = document.getElementById('replies'+id);
    if(el) el.style.display = el.style.display==='none'?'block':'none';
}

function toggleReplyForm(id){
    const el = document.getElementById('replyForm'+id);
    if(el) el.style.display = el.style.display==='none'?'block':'none';
}

// BACK BUTTON
document.addEventListener('DOMContentLoaded', () => {
    const backBtn = document.getElementById('backBtn');

    backBtn.addEventListener('click', () => {
        <?php if(is_admin()): ?>
            window.location.href = '/blog/admin/posts.php';
        <?php else: ?>
            window.location.href = '/blog/index.php';
        <?php endif; ?>
    });
});
</script>

<?php include "../includes/footer.php"; ?>
