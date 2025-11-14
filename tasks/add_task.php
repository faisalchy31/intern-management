<?php
// tasks/add_task.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $assigned_to = intval($_POST['assigned_to'] ?? 0);
    $deadline = $_POST['deadline'] ?? null;
    $status = $_POST['status'] ?? 'pending';

    if (!$title) $errors[] = 'Title required.';
    if ($assigned_to <= 0) $errors[] = 'Assign to an intern.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title,description,assigned_to,status,deadline) VALUES (?,?,?,?,?)");
        $stmt->execute([$title,$description,$assigned_to,$status,$deadline]);
        header('Location: /intern_portal/tasks/view_tasks.php');
        exit;
    }
}

$interns = $pdo->query("SELECT id,name,email FROM users WHERE role='intern'")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>

<style>
/* Panel / Form Card */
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

@keyframes fadeInCard {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1; transform: translateY(0);}
}

/* Headings */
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

/* Responsive */
@media(max-width: 600px){
    .form-row {
        flex-direction: column;
    }
}
</style>

<div class="container">
  <div class="form-card">
    <h2>Add Task</h2>
    <?php if ($errors) foreach($errors as $e) echo "<p style='color:#b91c1c'>{$e}</p>"; ?>
    <form method="post" class="needs-validate">
      <label>Title</label>
      <input required name="title" type="text" />
      <label>Description</label>
      <textarea name="description"></textarea>
      <div class="form-row">
        <div class="col">
          <label>Assign to</label>
          <select name="assigned_to" required>
            <option value="">-- Select intern --</option>
            <?php foreach($interns as $i): ?>
              <option value="<?= $i['id'] ?>"><?= htmlspecialchars($i['name']) ?> (<?=htmlspecialchars($i['email'])?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <label>Deadline</label>
          <input type="date" name="deadline" />
        </div>
      </div>
      <div>
        <label>Status</label>
        <select name="status">
          <option value="pending">Pending</option>
          <option value="in-progress">In Progress</option>
          <option value="done">Done</option>
        </select>
      </div>
      <div style="margin-top:0.8rem;">
        <button class="btn" type="submit">Create Task</button>
        <a href="/intern_portal/tasks/view_tasks.php" class="btn ghost">Back</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
