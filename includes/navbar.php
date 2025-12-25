<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
<div class="container">
<a class="navbar-brand fw-bold" href="/blog/index.php">MyBlog</a>

<div class="collapse navbar-collapse">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="/blog/index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="/blog/search.php">Search</a></li>

<?php if(is_login()): ?>
<li class="nav-item"><a class="nav-link" href="/blog/posts/create.php">✍ Write</a></li>
<?php endif; ?>

<?php if(is_admin()): ?>
<li class="nav-item"><a class="nav-link text-warning" href="/blog/admin/index.php">Admin</a></li>
<?php endif; ?>
</ul>

<div class="d-flex align-items-center">
<?php if(is_login()): ?>
<span class="text-white me-3"><?= e(user()['fullname']) ?></span>
<a href="/blog/auth/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
<?php else: ?>
<a href="/blog/auth/login.php" class="btn btn-sm btn-outline-light me-2">Login</a>
<a href="/blog/auth/register.php" class="btn btn-sm btn-warning">Register</a>
<?php endif; ?>
</div>
</div>
</div>
</nav>
