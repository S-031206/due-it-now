<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];
$priorities = ['Low', 'Medium', 'High'];

// Editing an existing task? (add_task.php?edit=ID)
$editing = null;
$editId = (int)($_GET['edit'] ?? $_POST['task_id'] ?? 0);
if ($editId) {
    $st = $conn->prepare("SELECT t.*, s.subject_name FROM tasks t LEFT JOIN subjects s ON s.subject_id = t.subject_id WHERE t.task_id = ? AND t.user_id = ?");
    $st->execute([$editId, $uid]);
    $editing = $st->fetch() ?: null;
}

$form = [
    'title'        => $editing['title'] ?? '',
    'subject_name' => $editing['subject_name'] ?? '',
    'description'  => $editing['description'] ?? '',
    'due_date'     => $editing['due_date'] ?? '',
    'priority'     => $editing['priority'] ?? 'Medium',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'title'        => trim($_POST['title'] ?? ''),
        'subject_name' => trim($_POST['subject_name'] ?? ''),
        'description'  => trim($_POST['description'] ?? ''),
        'due_date'     => $_POST['due_date'] ?? '',
        'priority'     => in_array($_POST['priority'] ?? '', $priorities, true) ? $_POST['priority'] : 'Medium',
    ];

    if ($form['title'] === '')           $error = 'Please enter a task title.';
    elseif (!strtotime($form['due_date'])) $error = 'Please select a due date.';

    if (!$error) {
        $subjectId = subject_id_for($conn, $uid, $form['subject_name']);

        if ($editing) {
            $conn->prepare("UPDATE tasks SET subject_id = ?, title = ?, description = ?, due_date = ?, priority = ? WHERE task_id = ? AND user_id = ?")
                 ->execute([$subjectId, $form['title'], $form['description'], $form['due_date'], $form['priority'], $editId, $uid]);
            // Re-schedule the reminder in case the due date changed
            $conn->prepare("DELETE FROM notifications WHERE task_id = ? AND user_id = ? AND is_read = 0")->execute([$editId, $uid]);
            if ($editing['status'] === 'Pending') {
                schedule_notification($conn, $editId, $uid, $form['title'], $form['due_date']);
            }
            flash('Task updated.');
        } else {
            $conn->prepare("INSERT INTO tasks (user_id, subject_id, title, description, due_date, priority) VALUES (?, ?, ?, ?, ?, ?)")
                 ->execute([$uid, $subjectId, $form['title'], $form['description'], $form['due_date'], $form['priority']]);
            schedule_notification($conn, (int)$conn->lastInsertId(), $uid, $form['title'], $form['due_date']);
            flash('Task added.');
        }
        header('Location: ' . ($editing && $editing['status'] === 'Completed' ? 'completed.php' : 'tasks.php'));
        exit;
    }
}

// Existing subjects, suggested while typing in the Subject box
$subs = $conn->prepare("SELECT subject_name FROM subjects WHERE user_id = ? ORDER BY subject_name");
$subs->execute([$uid]);
$subjectNames = $subs->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = $editing ? 'Edit Task' : 'Add Tasks';
$active = 'add';
$back = 'tasks.php';
require 'partials/header.php';
?>
<?php if ($error): ?><div class="flash flash--error"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="task-form">
    <?php if ($editing): ?><input type="hidden" name="task_id" value="<?= $editId ?>"><?php endif; ?>

    <label>Task Title
        <input type="text" name="title" maxlength="150" placeholder="e.g. Science Act" value="<?= e($form['title']) ?>" required>
    </label>

    <label>Subject
        <input type="text" name="subject_name" maxlength="100" placeholder="e.g. Earth and Science" list="subject-list" value="<?= e($form['subject_name']) ?>">
        <datalist id="subject-list">
            <?php foreach ($subjectNames as $n): ?><option value="<?= e($n) ?>"><?php endforeach; ?>
        </datalist>
    </label>

    <label>Description
        <textarea name="description" rows="2" placeholder="Add more details..."><?= e($form['description']) ?></textarea>
    </label>

    <label>Due Date
        <span class="input-icon">
            <i class="ri-calendar-2-line"></i>
            <input type="date" name="due_date" value="<?= e($form['due_date']) ?>" required>
        </span>
    </label>

    <fieldset>
        <legend>Priority Level</legend>
        <div class="priority-pills">
            <?php foreach ($priorities as $p): ?>
                <label class="priority priority--<?= strtolower($p) ?>">
                    <input type="radio" name="priority" value="<?= $p ?>" <?= $form['priority'] === $p ? 'checked' : '' ?>>
                    <span><?= $p ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <button type="submit" class="btn btn-maroon btn-block"><?= $editing ? 'Save Changes' : 'Save Task' ?></button>
</form>
<?php require 'partials/footer.php'; ?>
