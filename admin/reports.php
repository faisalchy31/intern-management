<?php
// admin/reports.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: /intern_portal/auth/login.php');
  exit;
}
require_once __DIR__ . '/../config/db_connect.php';
include __DIR__ . '/../includes/header.php';

// Example report: average progress per intern
$stmt = $pdo->query("SELECT u.id, u.name, AVG(dl.progress) as avg_progress, COUNT(dl.id) as logs FROM users u LEFT JOIN daily_logs dl ON u.id = dl.intern_id WHERE u.role='intern' GROUP BY u.id ORDER BY avg_progress DESC");
$rows = $stmt->fetchAll();
?>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: #e2e8f0;
    margin: 0;
    padding: 0;
    min-height: 100vh;
  }

  .container {
    max-width: 1000px;
    margin: 2rem auto;
    background: rgba(255,255,255,0.04);
    padding: 2rem;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 30px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease-in-out;
  }

  h2 {
    text-align: center;
    color: #f8fafc;
    font-size: 2rem;
    position: relative;
    margin-bottom: 2rem;
  }

  h2::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -10px;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    border-radius: 10px;
    background: #38bdf8;
  }

  .panel {
    background: rgba(255,255,255,0.05);
    padding: 2rem;
    border-radius: 15px;
    animation: slideUp 1.2s ease;
  }

  h3 {
    color: #38bdf8;
    font-size: 1.3rem;
    margin-bottom: 1rem;
    border-left: 4px solid #38bdf8;
    padding-left: 10px;
    letter-spacing: 0.5px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
    background: rgba(255,255,255,0.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  }

  th, td {
    padding: 1rem;
    text-align: left;
  }

  thead {
    background: #38bdf8;
    color: #0f172a;
  }

  tbody tr {
    transition: background 0.3s, transform 0.3s;
  }

  tbody tr:nth-child(even) {
    background: rgba(255,255,255,0.03);
  }

  tbody tr:hover {
    background: rgba(56,189,248,0.15);
    transform: scale(1.02);
  }

  td:nth-child(2) {
    font-weight: 600;
    color: #fbbf24;
  }

  td:nth-child(3) {
    color: #a5b4fc;
  }

  p {
    text-align: center;
    color: #94a3b8;
    font-style: italic;
    animation: fadeIn 1.5s ease;
  }

  /* Animations */
  @keyframes fadeIn {
    from {opacity: 0; transform: scale(0.95);}
    to {opacity: 1; transform: scale(1);}
  }

  @keyframes slideUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
  }

  /* Responsive */
  @media (max-width: 700px) {
    table, thead, tbody, th, td, tr {
      display: block;
    }
    thead {display: none;}
    tr {
      background: rgba(255,255,255,0.03);
      margin-bottom: 1rem;
      border-radius: 10px;
      padding: 1rem;
    }
    td {
      text-align: right;
      position: relative;
      padding: 0.6rem 0;
    }
    td::before {
      content: attr(data-label);
      position: absolute;
      left: 0;
      width: 50%;
      color: #38bdf8;
      font-weight: 600;
      text-align: left;
    }
  }
</style>

<div class="container">
  <h2>Reports</h2>
  <div class="panel">
    <h3>Average Progress by Intern</h3>
    <?php if (empty($rows)): ?>
      <p>No data yet.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Name</th><th>Average Progress</th><th># Logs</th></tr></thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td data-label="Name"><?=htmlspecialchars($r['name'])?></td>
              <td data-label="Average Progress"><?= $r['avg_progress'] ? number_format($r['avg_progress'],1) . '%' : '—' ?></td>
              <td data-label="# Logs"><?= htmlspecialchars($r['logs']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
