<?php
// =============================================================================
// pages/login.php — Student sign-in
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();


if (!isset($_GET['force_login']) || $_GET['force_login'] != 1) {
    if (isLoggedIn()) {
        redirect('pages/explore.php');
    }
}

$error = '';
$email = '';

// Login Processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = getDB()->prepare('SELECT StudentID, FullName, PasswordHash FROM users WHERE Email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['PasswordHash'])) {
            session_regenerate_id(true);
            $_SESSION['student_id']   = (int)$user['StudentID'];
            $_SESSION['student_name'] = $user['FullName'];
            setFlash('success', 'Welcome back, ' . $user['FullName'] . '!');
            redirect('pages/explore.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — TalentForge</title>
    <style>
        /* Basic styles for the clean login page */
        body { font-family: sans-serif; background: #f7f7f9; }
        .auth-wrapper { display: flex; justify-content: center; align-items: center; min-height: 80vh; }
        .auth-card { background: white; padding: 2rem; border-radius: 8px; width: 100%; max-width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .btn--primary { background: #1dbf73; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>

<?php 

if (isset($_GET['force_login']) && $_GET['force_login'] == 1) { ?>
  
<?php } else {
    require_once __DIR__ . '/../includes/header.php';
} ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Welcome Back</h1>
        <?php if ($error): ?><p style="color: red;"><?= h($error) ?></p><?php endif; ?>
        <form action="login.php<?= isset($_GET['force_login']) ? '?force_login=1' : '' ?>" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= h($email) ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn--primary">Sign In →</button>
        </form>
        <p style="margin-top: 1rem;">New here? <a href="<?= BASE_URL ?>/pages/register.php">Create a free account</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>