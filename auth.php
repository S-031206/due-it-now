<?php
// Shared helpers: session, database, login check, escaping, flash messages.

if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/configu.php';

// Escape output so user text can't break the page 
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Send visitors who aren't logged in to the login page
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Set a one-time message: flash('Saved!')  — show it: echo flash();
function flash($message = null, $type = 'ok') {
    if ($message !== null) {
        $_SESSION['flash'] = [$message, $type];
        return '';
    }
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="flash flash--' . e($t) . '">' . e($m) . '</div>';
    }
    return '';
}

// "Due today", "Tomorrow", "In 5 days", "3 days overdue"
function due_label($date) {
    $today = new DateTime('today');
    $due   = new DateTime($date);
    $days  = (int)$today->diff($due)->format('%r%a');
    if ($days < 0)   return [abs($days) . ($days == -1 ? ' day' : ' days') . ' overdue', 'overdue'];
    if ($days === 0) return ['Due today', 'today'];
    if ($days === 1) return ['Tomorrow', 'soon'];
    if ($days <= 7)  return ["In $days days", 'soon'];
    return [date('M j', strtotime($date)), 'later'];
}

// The Add Task form has a typed Subject box: reuse the user's subject with
// that name, or create it. Returns subject_id or null if left blank.
function subject_id_for($conn, $userId, $name) {
    $name = mb_substr(trim($name), 0, 100);
    if ($name === '') return null;
    $q = $conn->prepare("SELECT subject_id FROM subjects WHERE user_id = ? AND subject_name = ?");
    $q->execute([$userId, $name]);
    if ($id = $q->fetchColumn()) return (int)$id;
    $conn->prepare("INSERT INTO subjects (user_id, subject_name) VALUES (?, ?)")->execute([$userId, $name]);
    return (int)$conn->lastInsertId();
}

// Only allow redirects back to our own pages
function safe_back($page, $default = 'tasks.php') {
    $allowed = ['dashboard.php', 'tasks.php', 'completed.php'];
    $base = strtok((string)$page, '?');
    return in_array($base, $allowed, true) ? $page : $default;
}

// Create the reminder row for a task: 8:00 AM the day before it's due
// (or right now if that time has already passed).
function schedule_notification($conn, $taskId, $userId, $title, $dueDate) {
    $notifyAt = date('Y-m-d 08:00:00', strtotime($dueDate . ' -1 day'));
    if (strtotime($notifyAt) < time()) {
        $notifyAt = date('Y-m-d H:i:s');
        $message  = strtotime($dueDate) < strtotime('today')
            ? "\"$title\" is overdue."
            : "\"$title\" is due " . (date('Y-m-d') === $dueDate ? 'today.' : 'tomorrow.');
    } else {
        $message = "\"$title\" is due tomorrow.";
    }
    $stmt = $conn->prepare("INSERT INTO notifications (task_id, user_id, message, notify_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([$taskId, $userId, mb_substr($message, 0, 255), $notifyAt]);
}
