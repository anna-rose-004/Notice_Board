<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Notice Board</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f9f9;
    }
    .navbar {
        background: #3d87c0ff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    .navbar-brand {
        color: white !important;
        font-weight: 600;
        font-size: 1.4rem;
        letter-spacing: 0.5px;
    }
    .navbar-nav .nav-link {
        color: white !important;
        font-weight: 500;
        margin: 0 10px;
        position: relative;
        transition: all 0.3s ease;
    }
    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 3px;
        width: 0;
        height: 2px;
        background: #fff;
        transition: width 0.3s;
    }
    .navbar-nav .nav-link:hover::after {
        width: 100%;
    }
    .navbar-nav .nav-link:hover {
        color: #e0e0e0 !important;
    }
    .navbar-toggler {
        border: none;
    }
    .navbar-toggler:focus {
        box-shadow: none;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">📢 Notice Board</a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="notices.php">All Notices</a></li>

        <?php if (empty($_SESSION['username'])): ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
