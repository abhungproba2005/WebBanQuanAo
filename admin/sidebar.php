<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
  body {
    background: #f4f6f9;
    font-family: "Segoe UI", sans-serif;
  }
  .sidebar {
    height: 100vh;
    background: #343a40;
    color: #fff;
    padding: 1rem;
    position: fixed;
    top: 0; left: 0;
    width: 220px;
  }
  .sidebar a {
    color: #adb5bd;
    display: block;
    padding: .5rem 1rem;
    text-decoration: none;
    border-radius: .3rem;
    margin-bottom: .3rem;
  }
  .sidebar a:hover, .sidebar a.active {
    background: #495057;
    color: #fff;
  }
  .content {
    margin-left: 240px;
    padding: 2rem;
  }
  .navbar {
    margin-left: 220px;
  }
</style>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="mb-4">Admin Panel</h4>
  <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">📦 Sản phẩm</a>
  <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF'])=='orders.php'?'active':'' ?>">🛒 Đơn hàng</a>
  <a href="users.php" class="<?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>">👤 Người dùng</a>
  <a href="../index.php">🏠 Trang chủ</a>
  <a href="../logout.php" class="text-danger">🚪 Đăng xuất</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">Xin chào, <?= htmlspecialchars($_SESSION['user']['username'] ?? 'Admin') ?></span>
  </div>
</nav>
