<?php
session_start();
require_once "db.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];

// Lấy danh sách đơn hàng của user
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE username = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $user['username']);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đơn hàng của tôi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }
    h2 {
      font-weight: bold;
      color: #0d6efd;
    }
    .card {
      border-radius: .8rem;
      overflow: hidden;
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,.08);
    }
    .table thead {
      background: #0d6efd;
      color: #fff;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .product-item {
      display: flex;
      align-items: center;
      margin-bottom: .5rem;
    }
    .product-item img {
      height: 40px;
      width: 40px;
      object-fit: cover;
      margin-right: 10px;
      border-radius: .3rem;
      border: 1px solid #dee2e6;
    }
    .btn-back {
      border-radius: .4rem;
    }
  </style>
</head>
<body class="container py-4">

  <div class="card">
    <div class="card-header bg-white">
      <h2 class="mb-0">🛒 Đơn hàng của tôi</h2>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th width="60">STT</th>
              <th>Ngày đặt</th>
              <th width="140">Tổng tiền</th>
              <th>Sản phẩm đã mua</th>
              <th width="140">Trạng thái</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($orders)): ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Bạn chưa có đơn hàng nào.</td>
              </tr>
            <?php else: ?>
              <?php 
                $stt = 1;
                foreach($orders as $row): 
              ?>
                <tr>
                  <td><?= $stt++ ?></td>
                  <td><?= htmlspecialchars($row['created_at']) ?></td>
                  <td><span class="fw-bold text-danger"><?= number_format($row['total'],0,',','.') ?> đ</span></td>
                  <td>
                    <?php
                      $stmt2 = $mysqli->prepare("
                        SELECT p.name, p.image, od.quantity 
                        FROM order_details od 
                        JOIN products p ON od.product_id = p.id 
                        WHERE od.order_id = ?
                      ");
                      $stmt2->bind_param("i", $row['id']);
                      $stmt2->execute();
                      $result2 = $stmt2->get_result();
                      while($prod = $result2->fetch_assoc()):
                    ?>
                      <div class="product-item">
                        <img src="<?= !empty($prod['image']) ? 'uploads/'.htmlspecialchars($prod['image']) : 'https://via.placeholder.com/50' ?>" alt="">
                        <span><?= htmlspecialchars($prod['name']) ?> <small class="text-muted">(x<?= $prod['quantity'] ?>)</small></span>
                      </div>
                    <?php endwhile; ?>
                  </td>
                  <td>
                    <?php
                      if ($row['status'] == 'pending') {
                          echo "<span class='badge bg-warning text-dark'>⏳ Chờ duyệt</span>";
                      } elseif ($row['status'] == 'confirmed') {
                          echo "<span class='badge bg-primary'>📦 Đang xử lý</span>";
                      } elseif ($row['status'] == 'paid') {
                          echo "<span class='badge bg-success'>✅ Thành công</span>";
                      } else {
                          echo "<span class='badge bg-danger'>❌ Đã hủy</span>";
                      }
                    ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <a href="index.php" class="btn btn-secondary btn-back mt-3">⬅️ Về trang chủ</a>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
