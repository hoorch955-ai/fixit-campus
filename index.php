<?php
// Module 1: User Management - Login
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin.php' : 'student.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'student.php'));
            exit;
        }
        $error = 'Invalid email or password.';
    }
}

page_header('Login');
?>
<div class="card narrow">
    <h1>Login</h1>
    <p class="muted">Report campus facility problems and track their status.</p>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert success">Registration successful. Please log in.</div>
    <?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
        <label>Password</label>
        <input type="password" name="password">
        <button type="submit">Login</button>
    </form>
    <p>New student? <a href="register.php">Create an account</a></p>
</div>
<?php page_footer(); ?>
