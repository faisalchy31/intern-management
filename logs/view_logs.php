<?php
// logs/view_logs.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';
$user = $_SESSION['user'];

if ($user['role'] === 'admin') {
    $stmt = $pdo->query("SELECT dl.*, u.name as intern_name, t.title as task_title FROM daily_logs dl LEFT JOIN users u ON dl.intern_id = u.id LEFT JOIN tasks t ON dl.task_id = t.id ORDER BY dl.date DESC");
    $logs = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT dl.*, u.name as intern_name, t.title as task_title FROM daily_logs dl LEFT JOIN users u ON dl.intern_id = u.id LEFT JOIN tasks t ON dl.task_id = t.id WHERE dl.intern_id = ? ORDER BY dl.date DESC");
    $stmt->execute([$user['id']]);
    $logs = $stmt->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<style>
  .panel {
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(15px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.2);
    padding: 1.5rem;
    margin-top: 1rem;
    animation: fadeInPanel 1s ease-out;
  }

  @keyframes fadeInPanel {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  h2 {
    color: #fff;
    text-align: center;
  }

  .btn {
    display: inline-block;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff !important;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(30,82,152,0.3);
  }

  table.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    overflow: hidden;
    animation: fadeInTable 1s ease-out;
  }

  @keyframes fadeInTable {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
  }

  table.table th, table.table td {
    padding: 0.8rem 1rem;
    text-align: left;
    color: #fff;
  }

  table.table thead {
    background: rgba(255,255,255,0.15);
    font-weight: 600;
  }

  table.table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.2);
    transition: background 0.3s ease;
  }

  table.table tbody tr:hover {
    background: rgba(255,255,255,0.1);
  }

  @media(max-width: 768px){
    table.table, table.table thead, table.table tbody, table.table th, table.table td, table.table tr {
      display: block;
    }
    table.table thead {
      display: none;
    }
    table.table tbody tr {
      margin-bottom: 1rem;
      border-bottom: 2px solid rgba(255,255,255,0.2);
    }
    table.table tbody td {
      padding-left: 50%;
      position: relative;
    }
    table.table tbody td::before {
      content: attr(data-label);
      position: absolute;
      left: 1rem;
      font-weight: 600;
      color: #fff;
    }
  }
</style>

<div class="container">
  <h2>Daily Logs</h2>
  <div class="panel">
    <a href="/intern_portal/logs/add_log.php" class="btn">Add Log</a>
    <?php if (empty($logs)): ?>
      <p style="color:#fff;">No logs found.</p>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Date</th><th>Intern</th><th>Task</th><th>Progress</th><th>Remarks</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($logs as $l): ?>
          <tr>
            <td data-label="Date"><?=htmlspecialchars($l['date'])?></td>
            <td data-label="Intern"><?=htmlspecialchars($l['intern_name'])?></td>
            <td data-label="Task"><?=htmlspecialchars($l['task_title'])?></td>
            <td data-label="Progress"><?=htmlspecialchars($l['progress'])?>%</td>
            <td data-label="Remarks"><?=htmlspecialchars($l['remarks'])?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
