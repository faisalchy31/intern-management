<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: /intern_portal/auth/login.php');
  exit;
}
require_once __DIR__ . '/../config/db_connect.php';
include __DIR__ . '/../includes/header.php';

// basic stats
$total_interns = $pdo->query("SELECT COUNT(*) FROM users WHERE role='intern'")->fetchColumn();
$total_tasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$total_logs = $pdo->query("SELECT COUNT(*) FROM daily_logs")->fetchColumn();
?>
<style>
  body {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    font-family: 'Poppins', sans-serif;
    color: #e2e8f0;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  .container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.04);
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(10px);
    animation: fadeIn 1.2s ease-in-out;
  }

  h2 {
    text-align: center;
    color: #f1f5f9;
    font-size: 2rem;
    margin-bottom: 1.5rem;
    position: relative;
  }

  h2::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -10px;
    width: 80px;
    height: 3px;
    background: #38bdf8;
    transform: translateX(-50%);
    border-radius: 10px;
  }

  .card {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 15px;
    padding: 1.5rem;
    flex: 1;
    min-width: 200px;
    text-align: center;
    color: #f8fafc;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: slideUp 0.7s ease;
  }

  .card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 10px 25px rgba(56, 189, 248, 0.3);
  }

  .card h4 {
    font-size: 1.1rem;
    color: #38bdf8;
    margin-bottom: 0.5rem;
  }

  .card p {
    font-size: 1.8rem;
    font-weight: 600;
  }

  .panel {
    background: rgba(255, 255, 255, 0.05);
    padding: 1.5rem;
    border-radius: 15px;
    margin-top: 2rem;
    animation: fadeInUp 1s ease;
  }

  .panel h3 {
    color: #f8fafc;
    margin-bottom: 1rem;
    border-left: 4px solid #38bdf8;
    padding-left: 10px;
    font-size: 1.3rem;
  }

  .btn {
    display: inline-block;
    background: #38bdf8;
    color: #0f172a;
    padding: 0.7rem 1.4rem;
    margin-right: 1rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn:hover {
    background: #0ea5e9;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
  }

  .btn.ghost {
    background: transparent;
    color: #38bdf8;
    border: 1px solid #38bdf8;
  }

  .btn.ghost:hover {
    background: #38bdf8;
    color: #0f172a;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: scale(0.95);}
    to {opacity: 1; transform: scale(1);}
  }

  @keyframes slideUp {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  @keyframes fadeInUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
  }

  @media (max-width: 700px) {
    .card {
      flex: 100%;
    }
    .btn {
      margin-bottom: 0.8rem;
    }
  }
</style>

<div class="container">
  <h2>Admin Dashboard</h2>
  <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;">
    <div class="card"><h4>Total Interns</h4><p><?= $total_interns ?></p></div>
    <div class="card"><h4>Total Tasks</h4><p><?= $total_tasks ?></p></div>
    <div class="card"><h4>Total Logs</h4><p><?= $total_logs ?></p></div>
  </div>

  <div class="panel" style="margin-top:1rem;">
    <h3>Quick Links</h3>
    <a class="btn" href="/intern_portal/admin/manage_interns.php">Manage Interns</a>
    <a class="btn ghost" href="/intern_portal/tasks/add_task.php">Add Task</a>
    <a class="btn" href="/intern_portal/admin/reports.php">Reports</a>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
