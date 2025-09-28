<?php
session_start();
require '../db.php';

// --- Kiểm tra quyền admin ---
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Xử lý xác nhận đã nhận tiền ---
if (isset($_GET['action']) && $_GET['action'] === 'paid' && isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $stmt = $mysqli->prepare("UPDATE orders SET status='paid' WHERE id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    header("Location: orders.php");
    exit;
}

// --- Lấy danh sách đơn hàng ---
$result = $mysqli->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin - Quản lý đơn hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: white;
      padding: 20px;
      position: fixed;
      left: 0; top: 0;
      width: 220px;
    }
    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px;
      margin-bottom: 8px;
      border-radius: 6px;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #0d6efd;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="mb-4">Admin Panel</h4>
    <a href="index.php">📦 Quản lý sản phẩm</a>
    <a href="orders.php" class="active">🛒 Quản lý đơn hàng</a>
    <a href="users.php">👤 Quản lý người dùng</a>
    <hr style="border-color: rgba(255,255,255,0.2)">
    <a href="../index.php">🏠 Trang chủ</a>
    <a href="../logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?')">🚪 Đăng xuất</a>
  </div>

  <!-- Nội dung chính -->
  <div class="content">
    <h2 class="mb-4">🛒 Danh sách đơn hàng</h2>
    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Khách hàng</th>
              <th>SĐT</th>
              <th>Địa chỉ</th>
              <th>Tổng tiền</th>
              <th>Trạng thái</th>
              <th>Ngày tạo</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($orders)): ?>
              <tr><td colspan="8" class="text-center">Không có đơn hàng nào.</td></tr>
            <?php else: ?>
              <?php foreach($orders as $row): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['phone']) ?></td>
                  <td><?= htmlspecialchars($row['address']) ?></td>
                  <td><?= number_format($row['total'], 0, ',', '.') ?> VNĐ</td>
                  <td>
                    <?php 
                      if ($row['status'] == 'pending') {
                          echo "<span class='badge bg-warning'>Chờ duyệt</span>";
                      } elseif ($row['status'] == 'confirmed') {
                          echo "<span class='badge bg-primary'>Chờ thanh toán</span>";
                      } elseif ($row['status'] == 'paid') {
                          echo "<span class='badge bg-success'>Đã thành công</span>";
                      } elseif ($row['status'] == 'cancel') {
                          echo "<span class='badge bg-danger'>Đã hủy</span>";
                      } else {
                          echo "<span class='badge bg-secondary'>Không xác định</span>";
                      }
                    ?>
                  </td>
                  <td><?= $row['created_at'] ?></td>
                  <td>
                    <a href="order_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">👁 Xem</a>
                    <?php if ($row['status'] == 'confirmed'): ?>
                      <a href="orders.php?action=paid&id=<?= $row['id'] ?>" 
                         class="btn btn-sm btn-success"
                         onclick="return confirm('Xác nhận đã nhận tiền từ khách hàng?')">
                         💰 Xác nhận đã nhận tiền
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
