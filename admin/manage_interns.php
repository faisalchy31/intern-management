<?php
// admin/manage_interns.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: /intern_portal/auth/login.php');
  exit;
}
require_once __DIR__ . '/../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
  $uid = intval($_POST['delete_user']);
  $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'intern'");
  $stmt->execute([$uid]);
  header('Location: /intern_portal/admin/manage_interns.php');
  exit;
}

$interns = $pdo->query("SELECT id,name,email FROM users WHERE role='intern'")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: #e2e8f0;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    overflow-x: hidden;
  }

  .container {
    max-width: 1000px;
    margin: 2rem auto;
    background: rgba(255, 255, 255, 0.04);
    padding: 2rem;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
    animation: fadeIn 1.2s ease-in-out;
  }

  h2 {
    text-align: center;
    color: #f8fafc;
    font-size: 2rem;
    position: relative;
    margin-bottom: 1.5rem;
  }

  h2::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -10px;
    transform: translateX(-50%);
    width: 90px;
    height: 3px;
    border-radius: 10px;
    background: #38bdf8;
  }

  .panel {
    background: rgba(255,255,255,0.05);
    padding: 1.5rem;
    border-radius: 15px;
    animation: fadeUp 1s ease;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
    overflow: hidden;
    border-radius: 10px;
    background: rgba(255,255,255,0.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    animation: slideUp 1s ease;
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
    transition: background 0.3s ease;
  }

  tbody tr:nth-child(even) {
    background: rgba(255,255,255,0.03);
  }

  tbody tr:hover {
    background: rgba(56,189,248,0.15);
    transform: scale(1.01);
  }

  .btn {
    display: inline-block;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    color: #fff;
    background: #ef4444;
    transition: all 0.3s ease;
  }

  .btn:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 5px 10px rgba(239,68,68,0.4);
  }

  p {
    text-align: center;
    color: #94a3b8;
    font-style: italic;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: scale(0.95);}
    to {opacity: 1; transform: scale(1);}
  }

  @keyframes fadeUp {
    from {opacity: 0; transform: translateY(25px);}
    to {opacity: 1; transform: translateY(0);}
  }

  @keyframes slideUp {
    from {opacity: 0; transform: translateY(40px);}
    to {opacity: 1; transform: translateY(0);}
  }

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
      padding: 0.5rem 0;
      text-align: right;
      position: relative;
    }
    td::before {
      content: attr(data-label);
      position: absolute;
      left: 0;
      width: 50%;
      font-weight: 600;
      color: #38bdf8;
      text-align: left;
    }
  }
</style>

<div class="container">
  <h2>Manage Interns</h2>
  <div class="panel">
    <?php if (empty($interns)): ?>
      <p>No interns registered yet.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($interns as $i): ?>
            <tr>
              <td data-label="Name"><?=htmlspecialchars($i['name'])?></td>
              <td data-label="Email"><?=htmlspecialchars($i['email'])?></td>
              <td data-label="Actions">
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete intern?');">
                  <input type="hidden" name="delete_user" value="<?= $i['id'] ?>">
                  <button class="btn" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
