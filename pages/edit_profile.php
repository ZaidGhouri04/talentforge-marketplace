<?php
// =============================================================================
// pages/edit_profile.php — Add/update personal info, skills, and projects
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();
requireLogin();

$db  = getDB();
$sid = currentStudentID();

// ── Load current data ────────────────────────────────────────────────────────
$user = $db->prepare('SELECT * FROM users WHERE StudentID = ?');
$user->execute([$sid]);
$user = $user->fetch();

$skillsStmt = $db->prepare('SELECT SkillName FROM skills WHERE StudentID = ?');
$skillsStmt->execute([$sid]);
$skills = array_column($skillsStmt->fetchAll(), 'SkillName');

$projectsStmt = $db->prepare('SELECT * FROM projects WHERE StudentID = ? ORDER BY CreatedAt DESC');
$projectsStmt->execute([$sid]);
$projects = $projectsStmt->fetchAll();

// =============================================================================
// Handle POST: profile info update
// =============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ── Update basic profile ─────────────────────────────────────────────────
    if ($action === 'update_profile') {
        $fullname   = trim($_POST['fullname']   ?? '');
        $university = trim($_POST['university'] ?? '');
        $bio        = trim($_POST['bio']        ?? '');
        
        // Default to existing avatar if no new file is uploaded
        $avatar_url = $user['AvatarURL'] ?? '';

        // New: Handle File Upload (Gallery Selection)
        if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/avatars/';
            
           
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileTmpPath = $_FILES['avatar_file']['tmp_name'];
            $fileName    = $_FILES['avatar_file']['name'];
            $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExt, $allowedExts)) {
                
                $newFileName = 'avatar_' . $sid . '_' . time() . '.' . $fileExt;
                $destPath    = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    
                    $avatar_url = 'uploads/avatars/' . $newFileName;
                } else {
                    setFlash('error', 'Failed to upload the image.');
                }
            } else {
                setFlash('error', 'Invalid file type. Only JPG, PNG, and GIF are allowed.');
            }
        }

        if (strlen($fullname) < 2) {
            setFlash('error', 'Full name is required.');
        } else {
            $stmt = $db->prepare(
                'UPDATE users SET FullName=?, University=?, Bio=?, AvatarURL=? WHERE StudentID=?'
            );
            $stmt->execute([$fullname, $university, $bio, $avatar_url, $sid]);
            $_SESSION['student_name'] = $fullname;
            setFlash('success', 'Profile updated successfully!');
        }
        redirect('pages/edit_profile.php');
    }

    // ── Add a skill ──────────────────────────────────────────────────────────
    if ($action === 'add_skill') {
        $skillName = trim($_POST['skill_name'] ?? '');
        if ($skillName) {
            $check = $db->prepare(
                'SELECT SkillID FROM skills WHERE StudentID=? AND SkillName=?'
            );
            $check->execute([$sid, $skillName]);
            if (!$check->fetch()) {
                $db->prepare('INSERT INTO skills (StudentID, SkillName) VALUES (?,?)')
                   ->execute([$sid, $skillName]);
                setFlash('success', '"' . $skillName . '" skill added.');
            } else {
                setFlash('error', 'You already have that skill listed.');
            }
        }
        redirect('pages/edit_profile.php');
    }

    // ── Delete a skill ───────────────────────────────────────────────────────
    if ($action === 'delete_skill') {
        $skillName = trim($_POST['skill_name'] ?? '');
        $db->prepare('DELETE FROM skills WHERE StudentID=? AND SkillName=?')
           ->execute([$sid, $skillName]);
        redirect('pages/edit_profile.php');
    }

    // ── Add / update a project ───────────────────────────────────────────────
    if ($action === 'save_project') {
        $projectID  = (int)($_POST['project_id'] ?? 0);
        $title      = trim($_POST['title']       ?? '');
        $desc       = trim($_POST['description'] ?? '');
        $url        = trim($_POST['project_url'] ?? '');

        if (!$title || !$desc) {
            setFlash('error', 'Project title and description are required.');
            redirect('pages/edit_profile.php');
        }

        if ($projectID > 0) {
            $stmt = $db->prepare(
                'UPDATE projects SET Title=?, Description=?, ProjectURL=?, AIBullets=NULL
                 WHERE ProjectID=? AND StudentID=?'
            );
            $stmt->execute([$title, $desc, $url, $projectID, $sid]);
        } else {
            $db->prepare(
                'INSERT INTO projects (StudentID, Title, Description, ProjectURL)
                 VALUES (?,?,?,?)'
            )->execute([$sid, $title, $desc, $url]);
        }
        setFlash('success', 'Project saved!');
        redirect('pages/edit_profile.php');
    }

    // ── Delete a project ─────────────────────────────────────────────────────
    if ($action === 'delete_project') {
        $projectID = (int)($_POST['project_id'] ?? 0);
        $db->prepare('DELETE FROM projects WHERE ProjectID=? AND StudentID=?')
           ->execute([$projectID, $sid]);
        setFlash('success', 'Project removed.');
        redirect('pages/edit_profile.php');
    }
}

// Re-fetch after possible updates
$user = $db->prepare('SELECT * FROM users WHERE StudentID = ?');
$user->execute([$sid]);
$user = $user->fetch();
$skillsStmt->execute([$sid]);
$skills = array_column($skillsStmt->fetchAll(), 'SkillName');
$projectsStmt->execute([$sid]);
$projects = $projectsStmt->fetchAll();

$pageTitle = 'Edit Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-wrapper">
    <div class="page-header">
        <h1>Edit Your Profile</h1>
        <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $sid ?>" class="btn btn--secondary">
            View Public Profile →
        </a>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════
         SECTION 1: Personal Info
    ═══════════════════════════════════════════════════════════════════════ -->
    <section class="card edit-section">
        <h2 class="section-title">Personal Info</h2>
       
        <form action="edit_profile.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_profile">
            <div class="form-row">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname"
                           value="<?= h($user['FullName']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="university">University</label>
                    <input type="text" id="university" name="university"
                           value="<?= h($user['University']) ?>">
                </div>
            </div>
            
            <!-- New: File Upload Field for Profile Picture -->
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="avatar_file">Profile Picture <span class="hint">(Choose an image from your device)</span></label>
                <input type="file" id="avatar_file" name="avatar_file" accept="image/png, image/jpeg, image/jpg, image/webp" style="display: block; margin-top: 5px;">
                
                <?php if (!empty($user['AvatarURL'])): ?>
                    <div style="margin-top: 10px; display: flex; align-items: center; gap: 10px;">
                        <img src="<?= BASE_URL ?>/<?= h($user['AvatarURL']) ?>" alt="Current Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc;">
                        <span style="font-size: 0.85rem; color: #666;">Current Picture</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="bio">Bio <span class="hint">(Tell others about yourself)</span></label>
                <textarea id="bio" name="bio" rows="4"><?= h($user['Bio'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn--primary">Save Changes</button>
        </form>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════════════
         SECTION 2: Skills
    ═══════════════════════════════════════════════════════════════════════ -->
    <section class="card edit-section">
        <h2 class="section-title">Skills</h2>

        <div class="skills-cloud">
            <?php foreach ($skills as $skill): ?>
                <form action="edit_profile.php" method="POST" class="skill-pill-form">
                    <input type="hidden" name="action"     value="delete_skill">
                    <input type="hidden" name="skill_name" value="<?= h($skill) ?>">
                    <span class="skill-pill">
                        <?= h($skill) ?>
                        <button type="submit" class="skill-delete" title="Remove skill">×</button>
                    </span>
                </form>
            <?php endforeach ?>
        </div>

        <form action="edit_profile.php" method="POST" class="inline-form">
            <input type="hidden" name="action" value="add_skill">
            <div class="form-row form-row--tight">
                <input type="text" name="skill_name" placeholder="e.g. React, Figma, Python"
                       maxlength="100" required>
                <button type="submit" class="btn btn--primary">+ Add Skill</button>
            </div>
        </form>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════════════
         SECTION 3: Projects
    ═══════════════════════════════════════════════════════════════════════ -->
    <section class="card edit-section">
        <h2 class="section-title">Projects & Portfolio</h2>

        <?php foreach ($projects as $proj): ?>
        <div class="project-edit-card">
            <form action="edit_profile.php" method="POST">
                <input type="hidden" name="action"     value="save_project">
                <input type="hidden" name="project_id" value="<?= (int)$proj['ProjectID'] ?>">
                <div class="form-group">
                    <label>Project Title</label>
                    <input type="text" name="title"
                           value="<?= h($proj['Title']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Description / README
                        <span class="hint">(Be detailed — AI will use this to generate resume bullets)</span>
                    </label>
                    <textarea name="description" rows="6"><?= h($proj['Description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Project URL <span class="hint">(GitHub, live demo, etc.)</span></label>
                    <input type="url" name="project_url"
                           value="<?= h($proj['ProjectURL'] ?? '') ?>"
                           placeholder="https://github.com/you/project">
                </div>
                <?php if ($proj['AIBullets']): ?>
                <div class="ai-bullets-preview">
                    <span class="ai-badge">✨ AI Resume Bullets</span>
                    <div class="ai-content"><?= nl2br(h($proj['AIBullets'])) ?></div>
                </div>
                <?php endif ?>
                <div class="form-actions">
                    <button type="submit" class="btn btn--secondary">Save Project</button>
                </div>
            </form>
            <form action="edit_profile.php" method="POST" class="delete-form"
                  onsubmit="return confirm('Delete this project permanently?')">
                <input type="hidden" name="action"     value="delete_project">
                <input type="hidden" name="project_id" value="<?= (int)$proj['ProjectID'] ?>">
                <button type="submit" class="btn btn--danger">Delete</button>
            </form>
        </div>
        <?php endforeach ?>

        <!-- Add New Project Form -->
        <details class="add-project-details">
            <summary class="btn btn--ghost">+ Add New Project</summary>
            <div class="add-project-body">
                <form action="edit_profile.php" method="POST">
                    <input type="hidden" name="action"     value="save_project">
                    <input type="hidden" name="project_id" value="0">
                    <div class="form-group">
                        <label>Project Title</label>
                        <input type="text" name="title" placeholder="My Awesome Project" required>
                    </div>
                    <div class="form-group">
                        <label>Description / README</label>
                        <textarea name="description" rows="6"
                                  placeholder="Describe what you built, the tech stack used, challenges solved, and the impact or results..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Project URL</label>
                        <input type="url" name="project_url" placeholder="https://github.com/...">
                    </div>
                    <button type="submit" class="btn btn--primary">Save Project</button>
                </form>
            </div>
        </details>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>