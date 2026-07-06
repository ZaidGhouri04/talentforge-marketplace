<?php
// =============================================================================
// pages/register.php — Student sign-up
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();

// Already logged in? Go to dashboard
if (isLoggedIn()) redirect('pages/explore.php');

$errors = [];
$old    = [];   // repopulate form on validation failure

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Sanitize inputs ───────────────────────────────────────────────────────
    $old['fullname']   = trim($_POST['fullname']   ?? '');
    $old['email']      = trim($_POST['email']       ?? '');
    $old['university'] = trim($_POST['university']  ?? '');
    $old['bio']        = trim($_POST['bio']         ?? '');
    $password          = $_POST['password']          ?? '';
    $password2         = $_POST['password2']         ?? '';

    // ── Validation ────────────────────────────────────────────────────────────
    if (strlen($old['fullname']) < 2)
        $errors[] = 'Full name must be at least 2 characters.';

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';

    if (strlen($old['university']) < 2)
        $errors[] = 'University name is required.';

    if (strlen($password) < 8)
        $errors[] = 'Password must be at least 8 characters.';

    if ($password !== $password2)
        $errors[] = 'Passwords do not match.';

    // ── Check for duplicate email ─────────────────────────────────────────────
    if (empty($errors)) {
        $stmt = getDB()->prepare('SELECT StudentID FROM users WHERE Email = ?');
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with that email already exists. Please log in.';
        }
    }

    // ── All clear — insert the new student ───────────────────────────────────
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = getDB()->prepare(
            'INSERT INTO users (FullName, Email, PasswordHash, University, Bio)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $old['fullname'],
            $old['email'],
            $hash,
            $old['university'],
            $old['bio'],
        ]);

        $newID = (int)getDB()->lastInsertId();

        // Auto-login after registration
        $_SESSION['student_id']   = $newID;
        $_SESSION['student_name'] = $old['fullname'];

        setFlash('success', 'Welcome to TalentForge, ' . $old['fullname'] . '! Complete your profile below.');
        redirect('pages/edit_profile.php');
    }
}

$pageTitle = 'Sign Up';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Join TalentForge</h1>
            <p>Create your student portfolio & find collaborators</p>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert--error">
                <ul class="error-list">
                    <?php foreach ($errors as $e): ?>
                        <li><?= h($e) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="register.php" method="POST" class="auth-form" novalidate>
            <div class="form-group">
                <label for="fullname">Full Name <span class="req">*</span></label>
                <input type="text" id="fullname" name="fullname"
                       value="<?= h($old['fullname'] ?? '') ?>"
                       placeholder="e.g. Aisha Malik" required>
            </div>

            <div class="form-group">
                <label for="email">University Email <span class="req">*</span></label>
                <input type="email" id="email" name="email"
                       value="<?= h($old['email'] ?? '') ?>"
                       placeholder="you@university.edu" required>
            </div>

            <div class="form-group">
                <label for="university">University <span class="req">*</span></label>
                <input type="text" id="university" name="university"
                       value="<?= h($old['university'] ?? '') ?>"
                       placeholder="e.g. LUMS, FAST-NUCES, IBA" required>
            </div>

            <div class="form-group">
                <label for="bio">Short Bio</label>
                <textarea id="bio" name="bio" rows="3"
                          placeholder="What are you passionate about building?"><?= h($old['bio'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password <span class="req">*</span></label>
                    <input type="password" id="password" name="password"
                           placeholder="Min. 8 characters" required>
                </div>
                <div class="form-group">
                    <label for="password2">Confirm Password <span class="req">*</span></label>
                    <input type="password" id="password2" name="password2"
                           placeholder="Repeat password" required>
                </div>
            </div>

            <button type="submit" class="btn btn--primary btn--full">
                Create Account →
            </button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="<?= BASE_URL ?>/pages/login.php">Sign in here</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
