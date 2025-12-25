<?php
include "../includes/header.php";
require_admin();

// Không cho xoá hoặc thay đổi role chính mình
$currentUserId = $_SESSION['user']['id'];

// Xoá user (Soft delete)
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];

    if ($id !== $currentUserId) {
        $stmt = $pdo->prepare("UPDATE users SET deleted_at = NOW() WHERE id=?");
        $stmt->execute([$id]);
    }
    header("Location: users.php");
    exit;
}

// Thay đổi role (user ↔ admin)
if (isset($_GET['toggle_role'])) {
    $id = (int)$_GET['toggle_role'];

    if ($id !== $currentUserId) {
        // Lấy role hiện tại
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id=? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if ($user) {
            $newRole = ($user['role'] === 'admin') ? 'user' : 'admin';
            $update = $pdo->prepare("UPDATE users SET role=? WHERE id=?");
            $update->execute([$newRole, $id]);
        }
    }
    header("Location: users.php");
    exit;
}

/* =====================================================
|  PAGING
===================================================== */
$limit = 10;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Tổng số user (không tính deleted)
$totalStmt = $pdo->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NULL");
$totalUsers = (int)$totalStmt->fetchColumn();
$totalPages = ($totalUsers > 0) ? ceil($totalUsers / $limit) : 1;

// Lấy danh sách user theo trang, không lấy deleted
$stmt = $pdo->prepare("SELECT * FROM users WHERE deleted_at IS NULL ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!-- HEADER -->
<div class="d-flex align-items-center mb-4">
    <a href="/blog/admin/index.php" class="btn btn-secondary me-3">
        ← Back
    </a>
    <h3 class="fw-bold mb-0">👤 Manage Users</h3>
</div>

<div class="card shadow-sm">
<div class="card-body p-0">

<table class="table table-striped table-hover mb-0">
<thead class="table-dark">
<tr>
    <th>Username</th>
    <th>Fullname</th>
    <th>Email</th>
    <th>Role</th>
    <th width="220">Actions</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $u): ?>
<tr>
    <td><?= e($u['username']) ?></td>
    <td><?= e($u['fullname']) ?></td>
    <td><?= e($u['email']) ?></td>
    <td>
        <?php if($u['role']=='admin'): ?>
            <span class="badge bg-danger">Admin</span>
        <?php else: ?>
            <span class="badge bg-secondary">User</span>
        <?php endif; ?>
    </td>

    <td>
        <?php if($u['id'] != $currentUserId): ?>
            <a href="?toggle_role=<?= $u['id'] ?>"
               class="btn btn-sm <?= $u['role']=='admin'?'btn-secondary':'btn-warning' ?>"
               onclick="return confirm('Change role for this user?')">
               <?= $u['role']=='admin'?'Demote':'Promote' ?>
            </a>

            <a href="?del=<?= $u['id'] ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Soft delete this user?')">
               Delete
            </a>
        <?php else: ?>
            <span class="text-muted">You</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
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
