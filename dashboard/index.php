<?php
// dashboard/index.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';
$user = $_SESSION['user'];

include __DIR__ . '/../includes/header.php';
?>
<style>
  /* ===== Dashboard Global ===== */
  body {
    background: linear-gradient(135deg, #0a192f, #1e2a47);
    color: #f1f1f1;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
  }

  .container {
    width: 90%;
    max-width: 1100px;
    margin: 120px auto 50px auto;
    animation: fadeIn 1s ease;
  }

  h2 {
    font-size: 2rem;
    color: #64ffda;
    text-align: center;
    margin-bottom: 2rem;
    text-shadow: 0 0 10px rgba(100,255,218,0.4);
  }

  h3 {
    color: #64ffda;
    margin-bottom: 1rem;
  }

  .panel {
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.1);
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    backdrop-filter: blur(10px);
    animation: fadeUp 0.8s ease;
  }

  .panel:hover {
    transform: translateY(-5px);
    transition: 0.3s ease;
  }

  .card {
    background: rgba(255,255,255,0.08);
    border-radius: 10px;
    padding: 1.2rem;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
  }

  .card:hover {
    background: rgba(100,255,218,0.1);
    transform: translateY(-5px);
  }

  .card h4 {
    color: #64ffda;
    font-size: 1.1rem;
  }

  .card-task {
    background: rgba(255,255,255,0.05);
    border-left: 4px solid #64ffda;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    transition: 0.3s ease;
    animation: fadeIn 1s ease;
  }

  .card-task:hover {
    background: rgba(100,255,218,0.1);
    transform: scale(1.02);
  }

  .task-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .badge {
    background: #64ffda;
    color: #0a192f;
    font-weight: 600;
    border-radius: 12px;
    padding: 0.2rem 0.8rem;
    font-size: 0.8rem;
    box-shadow: 0 0 10px rgba(100,255,218,0.3);
  }

  .btn {
    background: #64ffda;
    color: #0a192f;
    font-weight: 600;
    border-radius: 25px;
    padding: 0.5rem 1.3rem;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .btn:hover {
    background: #52dcb8;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(100,255,218,0.3);
  }

  .table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    overflow: hidden;
    border-radius: 10px;
  }

  .table th, .table td {
    padding: 0.9rem 1rem;
    text-align: left;
  }

  .table thead {
    background: rgba(100,255,218,0.1);
    color: #64ffda;
  }

  .table tr:nth-child(even) {
    background: rgba(255,255,255,0.03);
  }

  .table tr:hover {
    background: rgba(100,255,218,0.05);
    transition: 0.3s;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @media (max-width: 768px) {
    .container {
      width: 95%;
      margin-top: 100px;
    }
    .panel {
      padding: 1.5rem;
    }
  }
</style>

<div class="container">
  <h2>Welcome, <?=htmlspecialchars($user['name'])?></h2>

  <?php if ($user['role'] === 'admin'): ?>
    <div class="panel">
      <h3>Admin Overview</h3>
      <p><a href="/intern_portal/admin/dashboard.php" class="btn">Open Admin Dashboard</a></p>
      <div style="display:flex;gap:1rem;flex-wrap:wrap">
        <div class="card" style="min-width:200px">
          <?php
            $total_interns = $pdo->query("SELECT COUNT(*) FROM users WHERE role='intern'")->fetchColumn();
          ?>
          <h4>Total Interns</h4><p><?= $total_interns ?></p>
        </div>
        <div class="card" style="min-width:200px">
          <?php
            $total_tasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
            $open_tasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status!='done'")->fetchColumn();
          ?>
          <h4>Tasks</h4><p><?= $total_tasks ?> (<?= $open_tasks ?> open)</p>
        </div>
      </div>
    </div>

    <div class="panel">
      <h3>Manage Tasks</h3>
      <p><a href="/intern_portal/tasks/add_task.php" class="btn">Add Task</a></p>
      <?php include __DIR__ . '/../tasks/view_tasks.php'; ?>
    </div>

  <?php else: ?>
    <div class="panel">
      <h3>Your Tasks</h3>
      <p><a href="/intern_portal/logs/add_log.php" class="btn">Add Daily Log</a></p>
      <?php
      $stmt = $pdo->prepare("SELECT * FROM tasks WHERE assigned_to = ?");
      $stmt->execute([$user['id']]);
      $tasks = $stmt->fetchAll();
      if ($tasks):
      ?>
        <?php foreach($tasks as $task): ?>
          <div class="card-task">
            <div class="task-meta">
              <strong><?=htmlspecialchars($task['title'])?></strong>
              <span class="badge"><?=htmlspecialchars($task['status'])?></span>
            </div>
            <p><?=nl2br(htmlspecialchars($task['description']))?></p>
            <small>Deadline: <?=htmlspecialchars($task['deadline'])?></small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No tasks assigned yet.</p>
      <?php endif; ?>
    </div>

    <div class="panel">
      <h3>Your Recent Logs</h3>
      <?php
      $stmt = $pdo->prepare("SELECT dl.*, t.title FROM daily_logs dl LEFT JOIN tasks t ON dl.task_id = t.id WHERE dl.intern_id = ? ORDER BY dl.date DESC LIMIT 5");
      $stmt->execute([$user['id']]);
      $logs = $stmt->fetchAll();
      if ($logs):
      ?>
        <table class="table">
          <thead><tr><th>Date</th><th>Task</th><th>Progress</th><th>Remarks</th></tr></thead>
          <tbody>
            <?php foreach($logs as $l): ?>
              <tr>
                <td><?=htmlspecialchars($l['date'])?></td>
                <td><?=htmlspecialchars($l['title'] ?? '—')?></td>
                <td><?=htmlspecialchars($l['progress'])?>%</td>
                <td><?=htmlspecialchars($l['remarks'])?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>No logs yet — start by adding today's log.</p>
      <?php endif; ?>
    </div>

  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
