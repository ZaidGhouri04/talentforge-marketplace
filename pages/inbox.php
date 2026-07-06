<?php
// =============================================================================
// pages/inbox.php — Redirect to messages.php (same UI, no recipient pre-selected)
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();
requireLogin();
header('Location: ' . BASE_URL . '/pages/messages.php');
exit;
