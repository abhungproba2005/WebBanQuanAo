<?php
session_start();
require_once '../db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Lấy danh sách sản phẩm
$stmt = $mysqli->prepare("SELECT id, name, price, image, created_at FROM products ORDER BY id DESC");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin - Quản lý sản phẩm</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }
    .sidebar {
      height: 100vh;
      background: #212529;
      color: #fff;
      padding: 1rem;
      position: fixed;
      top: 0; left: 0;
      width: 230px;
      display: flex;
      flex-direction: column;
    }
    .sidebar h4 {
      font-size: 1.2rem;
      font-weight: bold;
      margin-bottom: 1.5rem;
      text-align: center;
      color: #0d6efd;
    }
    .sidebar a {
      color: #adb5bd;
      display: block;
      padding: .6rem 1rem;
      text-decoration: none;
      border-radius: .4rem;
      font-size: 0.95rem;
      margin-bottom: .3rem;
      transition: all .2s ease;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #0d6efd;
      color: #fff;
    }
    .content {
      margin-left: 250px;
      padding: 2rem;
    }
    .navbar {
      margin-left: 230px;
      background: #0d6efd !important;
    }
    .navbar .navbar-brand {
      color: #fff;
      font-weight: 500;
    }
    .table thead {
      background: #0d6efd;
      color: #fff;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .card {
      border-radius: .7rem;
      overflow: hidden;
      border: none;
    }
    .card-header {
      background: #fff;
      border-bottom: 2px solid #e9ecef;
      font-weight: bold;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4>⚙️ Admin Panel</h4>
  <a href="index.php" class="active">📦 Sản phẩm</a>
  <a href="orders.php">🛒 Đơn hàng</a>
  <a href="users.php">👤 Người dùng</a>
  <a href="../index.php">🏠 Trang chủ</a>
  <a href="../logout.php" class="text-danger">🚪 Đăng xuất</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <span class="navbar-brand">Xin chào, <?= htmlspecialchars($_SESSION['user']['username']) ?> 👋</span>
  </div>
</nav>

<!-- Nội dung -->
<div class="content">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span>Danh sách sản phẩm</span>
      <a href="add_product.php" class="btn btn-success btn-sm">➕ Thêm sản phẩm</a>
    </div>
    <div class="card-body">
      <?php if (empty($products)): ?>
        <div class="alert alert-info">Chưa có sản phẩm nào.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th width="60">ID</th>
              <th>Tên sản phẩm</th>
              <th width="120">Ảnh</th>
              <th width="120">Giá</th>
              <th width="180">Ngày tạo</th>
              <th width="180">Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($products as $p): ?>
              <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>
                  <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" 
                       class="img-thumbnail" style="height:70px;object-fit:cover">
                </td>
                <td><span class="text-danger fw-bold"><?= number_format($p['price'],0,',','.') ?> đ</span></td>
                <td><?= $p['created_at'] ?></td>
                <td>
                  <a class="btn btn-primary btn-sm" href="edit_product.php?id=<?= $p['id'] ?>">✏️ Sửa</a>
                  <a class="btn btn-danger btn-sm" href="delete_product.php?id=<?= $p['id'] ?>" 
                     onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">🗑️ Xóa</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
