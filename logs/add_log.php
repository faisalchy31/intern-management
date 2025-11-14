<?php
// logs/add_log.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';

$user = $_SESSION['user'];
$errors = [];
$task_id = intval($_GET['task_id'] ?? 0);

// interns only or admins creating logs for interns
if ($user['role'] === 'intern') {
    $available_tasks_stmt = $pdo->prepare("SELECT id,title FROM tasks WHERE assigned_to = ?");
    $available_tasks_stmt->execute([$user['id']]);
    $available_tasks = $available_tasks_stmt->fetchAll();
} else {
    // admin may create logs for any intern
    $available_tasks = $pdo->query("SELECT id,title FROM tasks")->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = $user['role'] === 'admin' ? intval($_POST['intern_id']) : $user['id'];
    $date = $_POST['date'] ?? date('Y-m-d');
    $task_id = intval($_POST['task_id'] ?? 0);
    $progress = intval($_POST['progress'] ?? 0);
    $remarks = trim($_POST['remarks'] ?? '');

    if (!$intern_id || !$task_id) $errors[] = 'Intern and task required.';
    if ($progress < 0 || $progress > 100) $errors[] = 'Progress must be 0-100.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO daily_logs (intern_id,date,task_id,progress,remarks) VALUES (?,?,?,?,?)");
        $stmt->execute([$intern_id,$date,$task_id,$progress,$remarks]);
        header('Location: /intern_portal/logs/view_logs.php');
        exit;
    }
}

$interns = $pdo->query("SELECT id,name FROM users WHERE role='intern'")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<style>
  .form-card {
    max-width: 600px;
    margin: 2rem auto;
    padding: 2rem;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(15px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.2);
    animation: fadeInCard 1s ease-out;
  }

  @keyframes fadeInCard {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .form-card h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: #fff;
  }

  label {
    display: block;
    margin-top: 1rem;
    font-weight: 500;
    color: #f0f0f0;
  }

  input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], select, textarea {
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
    min-height: 80px;
    resize: vertical;
  }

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

  p[style*="color:#b91c1c"] {
    background: rgba(255,0,0,0.1);
    padding: 0.5rem 0.8rem;
    border-radius: 6px;
    margin-bottom: 0.5rem;
  }

  @media(max-width: 600px){
    .form-card {
      margin: 1rem;
      padding: 1.5rem;
    }
  }
</style>

<div class="container">
  <div class="form-card">
    <h2>Add Daily Log</h2>
    <?php if ($errors) foreach($errors as $e) echo "<p style='color:#b91c1c'>{$e}</p>"; ?>
    <form method="post" class="needs-validate">
      <?php if ($user['role'] === 'admin'): ?>
        <label>Intern</label>
        <select name="intern_id" required>
          <option value="">-- pick intern --</option>
          <?php foreach($interns as $i): ?>
            <option value="<?=$i['id']?>"><?=htmlspecialchars($i['name'])?></option>
          <?php endforeach;?>
        </select>
      <?php endif; ?>

      <label>Date</label>
      <input type="date" name="date" value="<?=date('Y-m-d')?>" />

      <label>Task</label>
      <select name="task_id" required>
        <option value="">-- pick task --</option>
        <?php foreach($available_tasks as $t): ?>
          <option value="<?=$t['id']?>" <?= $t['id']==$task_id ? 'selected':'' ?>><?=htmlspecialchars($t['title'])?></option>
        <?php endforeach; ?>
      </select>

      <label>Progress (%)</label>
      <input required type="number" name="progress" min="0" max="100" value="0">

      <label>Remarks</label>
      <textarea name="remarks"></textarea>

      <div style="margin-top:0.8rem;">
        <button class="btn" type="submit">Save Log</button>
        <a href="/intern_portal/logs/view_logs.php" class="btn ghost">Back</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
