<?php
// auth/login.php
session_start();
require_once __DIR__ . '/../config/db_connect.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Email and password required.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
            session_regenerate_id(true);
            header('Location: /intern_portal/dashboard/index.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
  body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
  }

  .container {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .form-card {
    background: #ffffff;
    padding: 2.5rem 3rem;
    border-radius: 1.2rem;
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 420px;
    text-align: center;
    animation: fadeInUp 0.8s ease-out;
    position: relative;
  }

  @keyframes fadeInUp {
    from {opacity: 0; transform: translateY(40px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .form-card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 1.2rem;
    background: linear-gradient(135deg, rgba(30,60,114,0.15), rgba(42,82,152,0.15));
    z-index: -1;
  }

  .form-card h2 {
    color: #1e3c72;
    margin-bottom: 1.5rem;
    font-size: 1.8rem;
    letter-spacing: 0.5px;
  }

  .panel p {
    margin: 0.5rem 0;
    font-size: 0.95rem;
  }

  .form-row {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
    margin-bottom: 1.8rem;
    text-align: left;
  }

  .form-row label {
    font-weight: 500;
    color: #2a5298;
    margin-bottom: 0.3rem;
    display: block;
  }

  .form-row input {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1.5px solid #d3d8e2;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .form-row input:focus {
    border-color: #1e3c72;
    box-shadow: 0 0 6px rgba(30,60,114,0.3);
    outline: none;
  }

  .btn {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    border: none;
    padding: 0.8rem 2rem;
    font-size: 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30,60,114,0.3);
  }

  .btn.ghost {
    background: none;
    color: #1e3c72;
    border: 2px solid #1e3c72;
    margin-left: 10px;
  }

  .btn.ghost:hover {
    background: #1e3c72;
    color: #fff;
  }

  /* Floating particle animation background */
  .bg-particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background: rgba(255,255,255,0.8);
    border-radius: 50%;
    animation: float 10s infinite ease-in-out;
  }

  @keyframes float {
    0% {transform: translateY(0) scale(1);}
    50% {transform: translateY(-40px) scale(1.3);}
    100% {transform: translateY(0) scale(1);}
  }

  /* Create random particle positions */
  <?php for($i=0;$i<25;$i++): ?>
  .bg-particle:nth-child(<?= $i+1 ?>) {
    top: <?= rand(0, 100) ?>%;
    left: <?= rand(0, 100) ?>%;
    animation-delay: <?= rand(0, 10) / 2 ?>s;
    animation-duration: <?= rand(7, 15) ?>s;
  }
  <?php endfor; ?>
</style>

<div class="container">
  <!-- Floating background particles -->
  <?php for($i=0;$i<25;$i++): ?>
    <div class="bg-particle"></div>
  <?php endfor; ?>

  <div class="form-card">
    <h2>Login</h2>
    <?php if ($errors): ?>
      <div class="panel">
        <?php foreach($errors as $e) echo "<p style='color:#b91c1c;font-weight:500'>{$e}</p>"; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="needs-validate">
      <div class="form-row">
        <div class="col">
          <label>Email</label>
          <input required type="email" name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
        </div>
        <div class="col">
          <label>Password</label>
          <input required type="password" name="password">
        </div>
      </div>
      <div>
        <button class="btn" type="submit">Login</button>
        <a href="/intern_portal/auth/register.php" class="btn ghost">Register</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
