<?php
// =============================================================================
// pages/messages.php — Peer-to-peer conversation thread
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();
requireLogin();

$db        = getDB();
$currentID = currentStudentID();
$toID      = (int)($_GET['to'] ?? 0);

// ── Validate recipient ───────────────────────────────────────────────────────
if ($toID && $toID !== $currentID) {
    $stmt = $db->prepare('SELECT StudentID, FullName FROM users WHERE StudentID = ?');
    $stmt->execute([$toID]);
    $recipient = $stmt->fetch();
} else {
    $recipient = null;
}

// ── Send a message ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $recipient) {
    $content = trim($_POST['content'] ?? '');
    if ($content) {
        $db->prepare(
            'INSERT INTO messages (SenderID, ReceiverID, Content) VALUES (?,?,?)'
        )->execute([$currentID, $toID, $content]);

        // Redirect-after-post to prevent duplicate on refresh
        header('Location: ' . BASE_URL . '/pages/messages.php?to=' . $toID);
        exit;
    }
}

// ── Mark received messages in this thread as read ────────────────────────────
if ($recipient) {
    $db->prepare(
        'UPDATE messages SET IsRead=1
         WHERE SenderID=? AND ReceiverID=? AND IsRead=0'
    )->execute([$toID, $currentID]);
}

// ── Load the conversation thread (if a recipient is active) ─────────────────
$thread = [];
if ($recipient) {
    $stmt = $db->prepare('
        SELECT m.*, u.FullName AS SenderName
        FROM messages m
        JOIN users u ON u.StudentID = m.SenderID
        WHERE (m.SenderID=? AND m.ReceiverID=?)
           OR (m.SenderID=? AND m.ReceiverID=?)
        ORDER BY m.CreatedAt ASC
    ');
    $stmt->execute([$currentID, $toID, $toID, $currentID]);
    $thread = $stmt->fetchAll();
}

// ── Load all conversations (inbox sidebar) ───────────────────────────────────
// Find distinct conversation partners
$inboxStmt = $db->prepare('
    SELECT
        u.StudentID,
        u.FullName,
        u.University,
        (
            SELECT Content
            FROM messages m2
            WHERE (m2.SenderID = u.StudentID AND m2.ReceiverID = :me1)
               OR (m2.SenderID = :me2 AND m2.ReceiverID = u.StudentID)
            ORDER BY m2.CreatedAt DESC
            LIMIT 1
        ) AS LastMessage,
        (
            SELECT m3.CreatedAt
            FROM messages m3
            WHERE (m3.SenderID = u.StudentID AND m3.ReceiverID = :me3)
               OR (m3.SenderID = :me4 AND m3.ReceiverID = u.StudentID)
            ORDER BY m3.CreatedAt DESC
            LIMIT 1
        ) AS LastAt,
        (
            SELECT COUNT(*)
            FROM messages m4
            WHERE m4.SenderID = u.StudentID
              AND m4.ReceiverID = :me5
              AND m4.IsRead = 0
        ) AS Unread
    FROM users u
    WHERE u.StudentID IN (
        SELECT DISTINCT
            CASE WHEN SenderID = :me6 THEN ReceiverID ELSE SenderID END
        FROM messages
        WHERE SenderID = :me7 OR ReceiverID = :me8
    )
    ORDER BY LastAt DESC
');
$inboxStmt->execute([
    ':me1' => $currentID, ':me2' => $currentID,
    ':me3' => $currentID, ':me4' => $currentID,
    ':me5' => $currentID, ':me6' => $currentID,
    ':me7' => $currentID, ':me8' => $currentID,
]);
$conversations = $inboxStmt->fetchAll();

$pageTitle = $recipient ? 'Chat with ' . h($recipient['FullName']) : 'Inbox';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="messages-layout">

    <!-- ═══════════════════════════════════════════════════════════════════════
         Sidebar: Conversation List
    ═══════════════════════════════════════════════════════════════════════ -->
    <aside class="inbox-sidebar card">
        <div class="inbox-header">
            <h2>Inbox</h2>
            <a href="<?= BASE_URL ?>/pages/explore.php"
               class="btn btn--sm btn--ghost">+ New</a>
        </div>

        <?php if (empty($conversations)): ?>
            <div class="inbox-empty">
                <p>No conversations yet.</p>
                <a href="explore.php">Explore students →</a>
            </div>
        <?php else: ?>
            <ul class="convo-list">
                <?php foreach ($conversations as $c): ?>
                <li class="convo-item <?= ((int)$c['StudentID'] === $toID) ? 'convo-item--active' : '' ?>">
                    <a href="messages.php?to=<?= (int)$c['StudentID'] ?>">
                        <div class="convo-avatar">
                            <?= strtoupper(substr($c['FullName'], 0, 1)) ?>
                            <?php if ((int)$c['Unread'] > 0): ?>
                                <span class="convo-unread"><?= (int)$c['Unread'] ?></span>
                            <?php endif ?>
                        </div>
                        <div class="convo-meta">
                            <span class="convo-name"><?= h($c['FullName']) ?></span>
                            <span class="convo-preview">
                                <?= h(mb_strimwidth($c['LastMessage'] ?? '', 0, 45, '…')) ?>
                            </span>
                        </div>
                    </a>
                </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </aside>

    <!-- ═══════════════════════════════════════════════════════════════════════
         Main: Message Thread
    ═══════════════════════════════════════════════════════════════════════ -->
    <div class="chat-main card">
        <?php if (!$recipient): ?>
            <div class="chat-empty">
                <p>Select a conversation or find someone new on
                   <a href="explore.php">Explore</a>.
                </p>
            </div>
        <?php else: ?>
            <div class="chat-header">
                <div class="chat-header-avatar">
                    <?= strtoupper(substr($recipient['FullName'], 0, 1)) ?>
                </div>
                <div>
                    <h3><?= h($recipient['FullName']) ?></h3>
                    <a href="profile.php?id=<?= $toID ?>" class="view-profile-link">
                        View Profile ↗
                    </a>
                </div>
            </div>

            <div class="chat-thread" id="chatThread">
                <?php if (empty($thread)): ?>
                    <p class="thread-empty">No messages yet. Say hello!</p>
                <?php endif ?>

                <?php foreach ($thread as $msg): ?>
                <?php $isMine = ((int)$msg['SenderID'] === $currentID); ?>
                <div class="msg-bubble <?= $isMine ? 'msg-bubble--mine' : 'msg-bubble--theirs' ?>">
                    <div class="msg-text"><?= nl2br(h($msg['Content'])) ?></div>
                    <div class="msg-time">
                        <?= date('M j, g:i a', strtotime($msg['CreatedAt'])) ?>
                    </div>
                </div>
                <?php endforeach ?>
            </div>

            <form action="messages.php?to=<?= $toID ?>" method="POST" class="chat-form">
                <textarea name="content" id="msgInput" rows="2"
                          placeholder="Type a message…"
                          required></textarea>
                <button type="submit" class="btn btn--primary">Send ↑</button>
            </form>
        <?php endif ?>
    </div>

</div>

<script>
// Auto-scroll to bottom of chat thread on page load
const thread = document.getElementById('chatThread');
if (thread) thread.scrollTop = thread.scrollHeight;

// Ctrl+Enter submits the message form
document.getElementById('msgInput')?.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        e.target.closest('form').submit();
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
