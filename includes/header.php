<?php
// =============================================================================
// includes/header.php — Optimized Header
// =============================================================================
if (!isset($pageTitle)) $pageTitle = 'TalentForge';
startSession();
$unread = 0;
if (isLoggedIn()) {
    $stmt = getDB()->prepare('SELECT COUNT(*) FROM messages WHERE ReceiverID = ? AND IsRead = 0');
    $stmt->execute([currentStudentID()]);
    $unread = (int)$stmt->fetchColumn();
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> — TalentForge</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { background-color: #ffffff; color: #404145; font-family: 'Inter', sans-serif; margin: 0; }
        .navbar { background-color: #ffffff !important; border-bottom: 1px solid #e4e5e7 !important; padding: 15px 50px; }
        .nav-inner { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
        .nav-brand { font-size: 1.5rem; font-weight: 800; color: #404145 !important; text-decoration: none; }
        .nav-links a { color: #404145 !important; font-weight: 600 !important; text-decoration: none; margin-left: 20px; }
        .btn-nav { background-color: #1dbf73 !important; color: white !important; padding: 8px 16px; border-radius: 4px; }
        .btn-nav--ghost { background: transparent !important; color: #404145 !important; }
        .badge { background: #ff7a00; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a class="nav-brand" href="<?= BASE_URL ?>/pages/explore.php">
            <span class="brand-icon">⚡</span> TalentForge
        </a>
        <div class="nav-links">
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/pages/explore.php">Explore</a>
                <a href="<?= BASE_URL ?>/pages/messages.php">Inbox <?php if ($unread > 0): ?><span class="badge"><?= $unread ?></span><?php endif ?></a>
                <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= currentStudentID() ?>">My Profile</a>
                <a href="<?= BASE_URL ?>/pages/edit_profile.php" class="btn-nav">Edit Profile</a>
                <a href="<?= BASE_URL ?>/pages/logout.php" class="btn-nav btn-nav--ghost">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/pages/login.php" class="btn-nav btn-nav--ghost">Login</a>
                <a href="<?= BASE_URL ?>/pages/register.php" class="btn-nav">Sign Up</a>
            <?php endif ?>
        </div>
    </div>
</nav>

<main class="main-content">
<?php if ($flash): ?>
    <div class="flash flash--<?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div>
<?php endif ?>