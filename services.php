<?php
// =============================================================================
// services.php — View Freelancers (Public & Privacy Protected)
// =============================================================================
require_once __DIR__ . '/includes/db.php';
startSession();

$db = getDB();
$selectedService = trim($_GET['service'] ?? '');
$profiles = [];
$profileSkills = [];

if ($selectedService !== '') {
    $stmt = $db->prepare("
        SELECT DISTINCT u.StudentID, u.FullName, u.University, u.Bio, u.AvatarURL 
        FROM users u 
        JOIN skills s ON u.StudentID = s.StudentID 
        WHERE s.SkillName LIKE ? 
        ORDER BY u.FullName ASC
    ");
    $stmt->execute(['%' . $selectedService . '%']);
    $profiles = $stmt->fetchAll();

    if (count($profiles) > 0) {
        $ids = array_column($profiles, 'StudentID');
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $skillStmt = $db->prepare("SELECT StudentID, SkillName FROM skills WHERE StudentID IN ($placeholders)");
        $skillStmt->execute($ids);
        $skillsData = $skillStmt->fetchAll();
        foreach ($skillsData as $row) {
            $profileSkills[$row['StudentID']][] = $row['SkillName'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Freelancers for <?= h($selectedService) ?> - TalentForge</title>
    <style>
        /* Reset & Static Header */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Macan', sans-serif; background: #f7f7f9; color: #404145; }
        .static-header { width: 100vw; background: #ffffff; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e4e5e7; }
        .static-logo { font-size: 1.5rem; font-weight: 800; color: #404145; text-decoration: none; }
        .static-logo span { color: #ff7a00; }
        .header-join-btn { background: #1dbf73; color: white; padding: 8px 20px; border-radius: 4px; text-decoration: none; font-weight: 600; }
        
        /* Page Content & Cards */
        .services-page-wrapper { padding: 4rem 2rem; max-width: 1200px; margin: 0 auto; min-height: 80vh; }
        .section-heading { font-size: 2.5rem; color: #404145; margin-bottom: 1rem; font-weight: 700; }
        .result-text { font-size: 1.1rem; color: #74767e; margin-bottom: 3rem; }
        .card { background: white; border: 1px solid #e4e5e7; border-radius: 8px; overflow: hidden; cursor: pointer; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        /* Privacy Modal */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 100; align-items: center; justify-content: center; }
        .modal--visible { display: flex; }
        .modal-overlay { position: absolute; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-box { position: relative; background: white; padding: 3rem 2rem; border-radius: 12px; width: 90%; max-width: 450px; text-align: center; z-index: 101; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .btn--primary { background: #1dbf73; color: white; padding: 12px 24px; border-radius: 4px; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 1rem; }
        .btn--ghost { background: transparent; border: none; color: #777; cursor: pointer; margin-left: 10px; font-size: 1rem; }
    </style>
</head>
<body>

    <!-- Static Header -->
    <nav class="static-header">
        <a href="<?= BASE_URL ?>/" class="static-logo">⚡ TalentForge</a>
        <a href="<?= BASE_URL ?>/pages/login.php?force_login=1" class="header-join-btn">Sign In</a>
    </nav>

    <div class="services-page-wrapper">
        <h1 class="section-heading">Freelancers for "<?= h($selectedService) ?>"</h1>
        
        <?php if (empty($profiles)): ?>
            <div class="card" style="padding: 3rem; text-align: center; cursor: default;">
                <h2>No freelancers found!</h2>
                <p class="result-text" style="margin-top: 10px;">Currently, no students have added "<?= h($selectedService) ?>" to their skills.</p>
                <a href="<?= BASE_URL ?>/" class="btn--primary">Go Back to Home</a>
            </div>
        <?php else: ?>
            <p class="result-text">Explore the best talent in <?= h($selectedService) ?>. Click on a profile to view more details.</p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                <?php foreach ($profiles as $p): ?>
                    <!-- HAR CLICK PAR HAMESHA POPUP AAYEGA -->
                    <div class="card public-profile-card" onclick="showAuthModal()">
                        <div style="height: 100px; background: #e4e5e7;"></div>
                        <div style="padding: 1.5rem; text-align: center; margin-top: -55px;">
                            <?php if (!empty($p['AvatarURL'])): ?>
                                <img src="<?= BASE_URL ?>/<?= h($p['AvatarURL']) ?>" alt="<?= h($p['FullName']) ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 4px solid white; margin: 0 auto 1rem; display: block; background: white; position: relative; z-index: 2;">
                            <?php else: ?>
                                <div style="width: 80px; height: 80px; background: #1dbf73; color: white; font-size: 2rem; font-weight: bold; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin: 0 auto 1rem; border: 4px solid white; position: relative; z-index: 2;">
                                    <?= strtoupper(substr($p['FullName'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <h3 style="margin: 0 0 0.25rem; color: #222; font-size: 1.2rem;"><?= h($p['FullName']) ?></h3>
                            <p style="font-size: 0.85rem; color: #777; margin-bottom: 1rem;">🎓 <?= h($p['University']) ?></p>
                            <div style="margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                                <?php 
                                $userSkills = $profileSkills[$p['StudentID']] ?? [];
                                foreach(array_slice($userSkills, 0, 3) as $skill): 
                                ?>
                                    <span style="background: #f5f5f5; color: #62646a; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; border: 1px solid #e4e5e7;"><?= h($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- PRIVACY POP-UP -->
    <div id="authModal" class="modal" aria-hidden="true">
        <div class="modal-overlay" onclick="closeAuthModal()"></div>
        <div class="modal-box">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🔒</div>
            <h2 style="margin-bottom: 1rem; color: #1a1a2e;">Login Required</h2>
            <p style="margin-bottom: 2rem; color: #555; font-size: 1.1rem;">
                To view full profiles and connect with these freelancers, you need to log in or sign up first.
            </p>
            <div>
                <!-- POPUP KA BUTTON BHI PRIVACY WALE LOGIN PAR JAYEGA -->
                <a href="<?= BASE_URL ?>/pages/login.php?force_login=1" class="btn--primary">Log In Now</a>
                <button class="btn--ghost" onclick="closeAuthModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script>
    const authModal = document.getElementById('authModal');
    // Session check hata di gayi hai. Click par always popup show hoga.
    function showAuthModal() {
        authModal.setAttribute('aria-hidden', 'false');
        authModal.classList.add('modal--visible');
    }
    function closeAuthModal() {
        authModal.setAttribute('aria-hidden', 'true');
        authModal.classList.remove('modal--visible');
    }
    </script>
</body>
</html>