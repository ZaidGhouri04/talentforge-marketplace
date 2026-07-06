<?php
// =============================================================================
// pages/explore.php — Talent Marketplace: search students by name / skill
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();
requireLogin();

$db         = getDB();
$currentID  = currentStudentID();
$query      = trim($_GET['q'] ?? '');
$students   = [];

$sql = '
SELECT DISTINCT
    u.StudentID,
    u.FullName,
    u.University,
    u.Bio,
    u.AvatarURL,
    (
        SELECT GROUP_CONCAT(s.SkillName ORDER BY s.SkillName SEPARATOR ", ")
        FROM skills s
        WHERE s.StudentID = u.StudentID
    ) AS SkillList
FROM users u
WHERE u.StudentID != :me
';

$params = ['me' => $currentID];

if ($query !== '') {
    $sql .= '
    AND (
        u.FullName   LIKE :q1
        OR u.University LIKE :q2
        OR u.Bio        LIKE :q3
        OR EXISTS (
            SELECT 1 FROM skills sk
            WHERE sk.StudentID = u.StudentID
              AND sk.SkillName LIKE :q4
        )
    )';
    $like = '%' . $query . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
    $params['q4'] = $like;
}

$sql .= ' ORDER BY u.FullName ASC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Explore Talent';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    
    body {
        background-image: url('<?= BASE_URL ?>/assets/background.jpg');
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center center;
        
        background-size: contain; 
       
        background-color: #f7f7f9; 
    }
    
   
    @media (min-width: 1024px) {
        body {
            background-size: cover; 
        }
    }
    .explore-hero h1 {
        color: #000000 !important;
    }
    
    .explore-hero p {
        color: #333333 !important; 
    }

    /* Transparent Container for readability */
    .page-wrapper {
        background: rgba(255, 255, 255, 0.98); 
        padding: 2rem;
        border-radius: 12px;
        margin: 20px auto;
        max-width: 1200px;
    }

    /* Green Theme for Cards */
    .student-card-avatar {
        background: #1dbf73 !important; 
        color: white;
        width: 80px; height: 80px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem; border-radius: 50%; font-size: 2rem;
    }
    
    .btn--primary { background: #1dbf73 !important; border: none !important; }
    .btn--primary:hover { background: #19a463 !important; }
    .skill-tag { border: 1px solid #1dbf73 !important; color: #1dbf73 !important; }
</style>

<div class="page-wrapper">
    <div class="explore-hero">
        <h1>Find Your Next Collaborator</h1>
        <form action="explore.php" method="GET" class="search-form">
            <div class="search-bar">
                <input type="text" name="q" value="<?= h($query) ?>" placeholder="Search by name, uni or skill…" id="searchInput">
                <button type="submit" class="btn btn--primary">Search</button>
            </div>
        </form>
    </div>

    <div class="students-grid">
        <?php foreach ($students as $s): ?>
        <div class="student-card card">
            <?php if (!empty($s['AvatarURL'])): ?>
                <img src="<?= BASE_URL ?>/<?= h($s['AvatarURL']) ?>" alt="<?= h($s['FullName']) ?>" class="student-card-avatar" style="object-fit: cover;">
            <?php else: ?>
                <div class="student-card-avatar">
                    <?= strtoupper(substr($s['FullName'], 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div class="student-card-body">
                <h3><?= h($s['FullName']) ?></h3>
                <p>🎓 <?= h($s['University']) ?></p>
                <?php if ($s['SkillList']): ?>
                <div class="student-skills">
                    <?php 
                    $skillArr = explode(', ', $s['SkillList']);
                    foreach (array_slice($skillArr, 0, 4) as $sk): ?>
                        <span class="skill-tag"><?= h($sk) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif ?>
            </div>
            <div class="student-card-footer">
                <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= (int)$s['StudentID'] ?>" class="btn btn--secondary btn--sm">View Profile</a>
                <a href="<?= BASE_URL ?>/pages/messages.php?to=<?= (int)$s['StudentID'] ?>" class="btn btn--primary btn--sm">💬 Message</a>
            </div>
        </div>
        <?php endforeach ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>