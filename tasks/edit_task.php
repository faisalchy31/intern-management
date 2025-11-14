<?php
// tasks/edit_task.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: /intern_portal/tasks/view_tasks.php');
    exit;
}

$errors = [];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();
if (!$task) {
    header('Location: /intern_portal/tasks/view_tasks.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $assigned_to = intval($_POST['assigned_to'] ?? 0);
    $deadline = $_POST['deadline'] ?? null;
    $status = $_POST['status'] ?? 'pending';
    if (!$title) $errors[] = 'Title required.';
    if ($assigned_to <= 0) $errors[] = 'Assign to an intern.';

    if (empty($errors)) {
        $update = $pdo->prepare("UPDATE tasks SET title=?,description=?,assigned_to=?,status=?,deadline=? WHERE id=?");
        $update->execute([$title,$description,$assigned_to,$status,$deadline,$id]);
        header('Location: /intern_portal/tasks/view_tasks.php');
        exit;
    }
}

$interns = $pdo->query("SELECT id,name FROM users WHERE role='intern'")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>

<style>
/* Form Card & Glassmorphism */
.form-card {
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(15px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.2);
    padding: 2rem;
    margin-top: 2rem;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeInCard 1s ease-out;
}

/* Fade-in animation */
@keyframes fadeInCard {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1; transform: translateY(0);}
}

/* Heading */
h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 1.5rem;
}

/* Labels & Inputs */
label {
    display: block;
    margin-top: 1rem;
    color: #f0f0f0;
    font-weight: 500;
}

input[type="text"], input[type="date"], textarea, select {
    width: 100%;
    padding: 0.6rem 0.8rem;
    margin-top: 0.3rem;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.25);
    background: rgba(255,255,255,0.05);
    color: #fff;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

input:focus, select:focus, textarea:focus {
    border-color: #ffde59;
    box-shadow: 0 0 8px rgba(255,222,89,0.5);
    outline: none;
    transform: translateY(-2px);
}

textarea {
    min-height: 100px;
    resize: vertical;
}

/* Buttons */
.btn {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff !important;
    border: none;
    padding: 0.6rem 1.4rem;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 1rem;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(30,82,152,0.3);
}

.btn.ghost {
    background: none;
    border: 2px solid #fff;
    color: #fff !important;
    margin-left: 0.5rem;
}

.btn.ghost:hover {
    background: #fff;
    color: #1e3c72 !important;
    transform: translateY(-2px);
}

/* Error messages */
p[style*="color:#b91c1c"] {
    background: rgba(255,0,0,0.1);
    padding: 0.5rem 0.8rem;
    border-radius: 6px;
    margin-bottom: 0.5rem;
}

/* Form row for two-column layout */
.form-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.form-row .col {
    flex: 1;
}

/* Responsive adjustments */
@media(max-width: 600px){
    .form-row {
        flex-direction: column;
    }
}
</style>

<div class="container">
  <div class="form-card">
    <h2>Edit Task</h2>
    <?php if ($errors) foreach($errors as $e) echo "<p style='color:#b91c1c'>{$e}</p>"; ?>
    <form method="post" class="needs-validate">
      <label>Title</label>
      <input required name="title" type="text" value="<?=htmlspecialchars($task['title'])?>" />
      <label>Description</label>
      <textarea name="description"><?=htmlspecialchars($task['description'])?></textarea>
      <div class="form-row">
        <div class="col">
          <label>Assign to</label>
          <select name="assigned_to" required>
            <option value="">-- Select intern --</option>
            <?php foreach($interns as $i): ?>
              <option value="<?= $i['id'] ?>" <?= $i['id']==$task['assigned_to'] ? 'selected':'' ?>><?= htmlspecialchars($i['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label>Deadline</label>
          <input type="date" name="deadline" value="<?=htmlspecialchars($task['deadline'])?>" />
        </div>
      </div>
      <div>
        <label>Status</label>
        <select name="status">
          <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Pending</option>
          <option value="in-progress" <?= $task['status']=='in-progress'?'selected':'' ?>>In Progress</option>
          <option value="done" <?= $task['status']=='done'?'selected':'' ?>>Done</option>
        </select>
      </div>
      <div style="margin-top:0.8rem;">
        <button class="btn" type="submit">Save</button>
        <a href="/intern_portal/tasks/view_tasks.php" class="btn ghost">Back</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
