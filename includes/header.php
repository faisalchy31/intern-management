<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<style>
  body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
  }

  .nav-glass {
    position: fixed;
    top: 0;
    width: 100%;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.25);
    z-index: 1000;
    transition: all 0.3s ease;
    animation: fadeInNav 1s ease-out;
  }

  @keyframes fadeInNav {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .nav-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0.8rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .brand {
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }

  .brand img.logo {
    height: 40px;
    width: auto;
    transition: transform 0.3s ease;
  }

  .brand img.logo:hover {
    transform: rotate(-5deg) scale(1.05);
  }

  .brand-title {
    font-size: 1.4rem;
    font-weight: 600;
    color: #fff;
    letter-spacing: 0.5px;
  }

  .nav-links a {
    margin-left: 1rem;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    transition: all 0.3s ease;
  }

  .nav-links a:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
  }

  .btn {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff !important;
    border: none;
    padding: 0.5rem 1.2rem;
    border-radius: 6px;
    cursor: pointer;
  }

  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(30,60,114,0.3);
  }

  .btn.ghost {
    background: none;
    color: #fff !important;
    border: 2px solid #fff;
  }

  .btn.ghost:hover {
    background: #fff;
    color: #1e3c72 !important;
  }

  .btn-logout {
    background: #ef4444;
    color: #fff !important;
  }

  .btn-logout:hover {
    background: #dc2626;
    transform: translateY(-2px);
  }

  .page-container {
    padding-top: 80px; /* offset for fixed header */
  }

  @media(max-width:768px){
    .nav-inner {
      flex-direction: column;
      gap: 0.6rem;
    }
    .nav-links a {
      margin-left: 0;
      display: block;
      width: 100%;
      text-align: center;
    }
  }
</style>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Intern Portal</title>
</head>
<body>
<header class="nav-glass">
  <div class="container nav-inner">
    <div class="brand">
      <img src="/intern_portal/assets/logo.png" alt="Logo" class="logo"/>
      <span class="brand-title">Intern Portal</span>
    </div>
    <nav class="nav-links">
      <a href="/intern_portal/index.html">Home</a>
      <?php if (isset($_SESSION['user'])): ?>
        <a href="/intern_portal/dashboard/index.php">Dashboard</a>
        <a href="/intern_portal/profile/index.php">Profile</a>
        <?php if($_SESSION['user']['role'] === 'admin'): ?>
          <a href="/intern_portal/admin/dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="/intern_portal/auth/logout.php" class="btn-logout">Logout</a>
      <?php else: ?>
        <a href="/intern_portal/auth/login.php" class="btn">Login</a>
        <a href="/intern_portal/auth/register.php" class="btn ghost">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="page-container">
