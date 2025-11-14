<?php
// profile/index.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /intern_portal/auth/login.php');
    exit;
}
require_once __DIR__ . '/../config/db_connect.php';
$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name && $email) {
        // simple update - do not allow role change here
        $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->execute([$name, $email, $user['id']]);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        header('Location: /intern_portal/profile/index.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container">
  <div class="profile">
    <div>
      <img src="/intern_portal/assets/avatar-placeholder.png" alt="avatar" class="avatar"/>
    </div>
    <div>
      <h2><?=htmlspecialchars($user['name'])?></h2>
      <p><strong>Email:</strong> <?=htmlspecialchars($user['email'])?></p>
      <p><strong>Role:</strong> <?=htmlspecialchars(ucfirst($user['role']))?></p>
      <div class="form-card" style="max-width:520px;">
        <h3>Edit Profile</h3>
        <form method="post" class="needs-validate">
          <label>Name</label>
          <input required name="name" type="text" value="<?=htmlspecialchars($user['name'])?>">
          <label>Email</label>
          <input required name="email" type="email" value="<?=htmlspecialchars($user['email'])?>">
          <div style="margin-top:0.6rem;">
            <button class="btn" type="submit">Save</button>
            <a class="btn ghost" href="/intern_portal/dashboard/index.php">Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
