<?php
// =============================================================================
// pages/profile.php — Public-facing student profile
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();
requireLogin();

$db         = getDB();
$viewID     = (int)($_GET['id'] ?? 0);
$currentID  = currentStudentID();
$isOwnProfile = ($viewID === $currentID);

if (!$viewID) {
    redirect('pages/explore.php');
}

// ── Fetch the viewed student ─────────────────────────────────────────────────
$stmt = $db->prepare('SELECT * FROM users WHERE StudentID = ?');
$stmt->execute([$viewID]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('error', 'Student profile not found.');
    redirect('pages/explore.php');
}

// ── Skills & Projects ────────────────────────────────────────────────────────
$skillsStmt = $db->prepare('SELECT SkillName FROM skills WHERE StudentID = ?');
$skillsStmt->execute([$viewID]);
$skills = array_column($skillsStmt->fetchAll(), 'SkillName');

$projStmt = $db->prepare('SELECT * FROM projects WHERE StudentID = ? ORDER BY CreatedAt DESC');
$projStmt->execute([$viewID]);
$projects = $projStmt->fetchAll();

$pageTitle = h($student['FullName']) . "'s Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="profile-wrapper">

    <!-- ═══════════════════════════════════════════════════════════════════════
         Profile Hero
    ═══════════════════════════════════════════════════════════════════════ -->
    <div class="profile-hero card">
       <?php if (!empty($student['AvatarURL'])): ?>
        <img src="<?= BASE_URL ?>/<?= h($student['AvatarURL']) ?>" alt="<?= h($student['FullName']) ?>" class="profile-avatar" style="object-fit: cover; border: 4px solid white; background: white; padding: 0;">
    <?php else: ?>
        <div class="profile-avatar">
            <?= strtoupper(substr($student['FullName'], 0, 1)) ?>
        </div>
    <?php endif; ?>
        <div class="profile-info">
            <h1><?= h($student['FullName']) ?></h1>
            <p class="profile-university">🎓 <?= h($student['University']) ?></p>
            <?php if ($student['Bio']): ?>
                <p class="profile-bio"><?= nl2br(h($student['Bio'])) ?></p>
            <?php endif ?>
        </div>
        <div class="profile-actions">
            <?php if ($isOwnProfile): ?>
                <a href="<?= BASE_URL ?>/pages/edit_profile.php" class="btn btn--secondary">
                    Edit Profile
                </a>
                <button id="generateResumeBtn" class="btn btn--primary" data-id="<?= $viewID ?>">
                    ✨ Generate AI Resume
                </button>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/pages/messages.php?to=<?= $viewID ?>"
                   class="btn btn--primary">
                    💬 Message / Hire
                </a>
            <?php endif ?>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════
         Skills
    ═══════════════════════════════════════════════════════════════════════ -->
    <?php if ($skills): ?>
    <section class="card profile-section">
        <h2>Skills</h2>
        <div class="skills-cloud">
            <?php foreach ($skills as $skill): ?>
                <a href="<?= BASE_URL ?>/pages/explore.php?q=<?= urlencode($skill) ?>"
                   class="skill-pill skill-pill--link"><?= h($skill) ?></a>
            <?php endforeach ?>
        </div>
    </section>
    <?php endif ?>

    <!-- ═══════════════════════════════════════════════════════════════════════
         Projects
    ═══════════════════════════════════════════════════════════════════════ -->
    <?php if ($projects): ?>
    <section class="profile-section">
        <h2 class="section-heading">Projects</h2>
        <div class="projects-grid">
            <?php foreach ($projects as $p): ?>
            <div class="project-card card">
                <div class="project-card-header">
                    <h3><?= h($p['Title']) ?></h3>
                    <?php if ($p['ProjectURL']): ?>
                        <a href="<?= h($p['ProjectURL']) ?>" target="_blank"
                           rel="noopener noreferrer" class="project-link">
                            ↗ View Project
                        </a>
                    <?php endif ?>
                </div>
                <p class="project-desc"><?= nl2br(h(mb_strimwidth($p['Description'], 0, 280, '…'))) ?></p>

                <?php if ($p['AIBullets']): ?>
                <div class="ai-bullets-section">
                    <span class="ai-badge">✨ AI-Generated Resume Points</span>
                    <ul class="ai-bullets-list">
                        <?php
                        // Each bullet point on its own line
                        $bullets = array_filter(
                            array_map('trim', explode("\n", $p['AIBullets']))
                        );
                        foreach ($bullets as $bullet): ?>
                            <li><?= h(ltrim($bullet, '•-* ')) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <?php endif ?>
            </div>
            <?php endforeach ?>
        </div>
    </section>
    <?php else: ?>
        <div class="empty-state card">
            <p>No projects listed yet.</p>
            <?php if ($isOwnProfile): ?>
                <a href="<?= BASE_URL ?>/pages/edit_profile.php">Add your first project →</a>
            <?php endif ?>
        </div>
    <?php endif ?>

</div>

<!-- ═══════════════════════════════════════════════════════════════════════════
     AI Resume Generation — Modal + JS handler
═══════════════════════════════════════════════════════════════════════════ -->
<?php if ($isOwnProfile): ?>
<div id="resumeModal" class="modal" aria-hidden="true">
    <div class="modal-overlay"></div>
    <div class="modal-box" role="dialog" aria-labelledby="modalTitle">
        <div id="resumeLoading" class="modal-state">
            <div class="spinner"></div>
            <p>Asking Groq AI to craft your resume…</p>
        </div>
        <div id="resumeContent" class="modal-state" hidden>
            <div id="resumeHTML"></div>
            <div class="modal-actions">
                <button class="btn btn--primary" onclick="printResume()">🖨️ Print / Save as PDF</button>
                <button class="btn btn--ghost" id="closeModal">Close</button>
            </div>
        </div>
        <div id="resumeError" class="modal-state" hidden>
            <p class="error-msg" id="resumeErrorMsg"></p>
            <button class="btn btn--ghost" id="closeModalErr">Close</button>
        </div>
    </div>
</div>

<script>
// ── Resume generation trigger ──────────────────────────────────────────────
document.getElementById('generateResumeBtn').addEventListener('click', async () => {
    const modal   = document.getElementById('resumeModal');
    const loading = document.getElementById('resumeLoading');
    const content = document.getElementById('resumeContent');
    const errDiv  = document.getElementById('resumeError');
    const errMsg  = document.getElementById('resumeErrorMsg');

    // Reset & show modal
    loading.hidden = false;
    content.hidden = true;
    errDiv.hidden  = true;
    modal.setAttribute('aria-hidden', 'false');
    modal.classList.add('modal--visible');

    try {
        const resp = await fetch('<?= BASE_URL ?>/api/generate_resume.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: <?= $currentID ?> })
        });

        const data = await resp.json();

        if (!resp.ok || data.error) {
            throw new Error(data.error || 'Unexpected server error.');
        }

        document.getElementById('resumeHTML').innerHTML = data.html;
        loading.hidden = true;
        content.hidden = false;

    } catch (err) {
        loading.hidden  = true;
        errMsg.textContent = err.message;
        errDiv.hidden   = false;
    }
});

// ── Close modal ───────────────────────────────────────────────────────────
function closeModal() {
    const modal = document.getElementById('resumeModal');
    modal.classList.remove('modal--visible');
    modal.setAttribute('aria-hidden', 'true');
}
document.getElementById('closeModal').addEventListener('click', closeModal);
document.getElementById('closeModalErr').addEventListener('click', closeModal);
document.querySelector('.modal-overlay').addEventListener('click', closeModal);
</script>
<script>
// ── Print function — print resume in new clean window  ──
function printResume() {
    const resumeContent = document.getElementById('resumeToPrint').innerHTML;

    const printWindow = window.open('', '_blank', 'width=900,height=700');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Resume</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body {
                    font-family: 'Georgia', serif;
                    max-width: 720px;
                    margin: 0 auto;
                    padding: 2rem;
                    color: #1a1a2e;
                    line-height: 1.6;
                }
                .resume-header {
                    border-bottom: 3px solid #5b6af5;
                    padding-bottom: 1rem;
                    margin-bottom: 1.5rem;
                }
                .resume-name {
                    font-size: 2rem;
                    font-weight: 700;
                    margin: 0 0 .25rem;
                    color: #1a1a2e;
                }
                .resume-contact { color: #555; font-size: .9rem; }
                .resume-section { margin-bottom: 1.5rem; }
                .resume-section-title {
                    font-size: 1rem;
                    text-transform: uppercase;
                    letter-spacing: .08em;
                    color: #5b6af5;
                    border-bottom: 1px solid #ccc;
                    padding-bottom: .25rem;
                    margin-bottom: .75rem;
                }
                .resume-skills { font-size: .95rem; color: #1a1a2e; }
                .resume-project { margin-bottom: 1rem; }
                .resume-project-title {
                    display: flex;
                    justify-content: space-between;
                    flex-wrap: wrap;
                }
                .resume-project-title strong { color: #1a1a2e; }
                .resume-link { font-size: .8rem; color: #5b6af5; }
                .resume-bullets { margin: .25rem 0 0 1.2rem; padding: 0; }
                .resume-bullets li {
                    margin-bottom: .25rem;
                    font-size: .93rem;
                    color: #1a1a2e;
                }
                .resume-footer {
                    margin-top: 2rem;
                    font-size: .75rem;
                    color: #aaa;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            ${resumeContent}
        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    };
}
</script>
<?php endif ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
