<?php
require "../config/database.php";

$error = "";

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $error = "Please enter username and password";
    } else {
        $u = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $u->execute([$username]);
        $user = $u->fetch();

        if ($user) {
            if ($user['deleted_at'] !== null) {
                $error = "This account has been locked.";
            } elseif (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;

                // Redirect theo role
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../index.php");
                }
                exit;
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #4f46e5, #0ea5e9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
        }
    </style>
</head>
<body>
    <div class="card login-card p-4">
        <div class="card-body">
            <h3 class="text-center mb-4 fw-bold">🔐 Login</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Enter username"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"
                        required
                    >
                </div>

                <button class="btn btn-primary w-100 py-2 fw-bold">
                    Login
                </button>
            </form>

            <div class="text-center mt-3">
                <small>
                    Don't have an account?
                    <a href="register.php" class="fw-bold text-decoration-none">Register</a>
                </small>
            </div>
        </div>
    </div>
</body>
</html>
