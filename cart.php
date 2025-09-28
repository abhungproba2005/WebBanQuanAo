<?php
session_start();
require_once "db.php";

// Không cho admin truy cập giỏ hàng
if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    die("Admin không thể sử dụng chức năng giỏ hàng.");
}

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Xử lý thêm/xóa/clear sản phẩm
$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($action === 'add' && $id > 0) {
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}
if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}

// Danh sách sản phẩm trong giỏ
$items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $stmt = $mysqli->prepare("SELECT id,name,price,image FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']] ?? 1;
        $row['qty'] = $qty;
        $row['sum'] = $row['price'] * $qty;
        $total += $row['sum'];
        $items[] = $row;
    }
}

// Xử lý đặt hàng
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $username = $_SESSION['user']['username'];

    if (empty($name) || empty($phone) || empty($address)) {
        die("Vui lòng nhập đầy đủ thông tin.");
    }
    if (empty($_SESSION['cart'])) {
        die("Giỏ hàng của bạn đang trống.");
    }

    // Tính lại tổng tiền
    $total = 0;
    $details = [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        $stmt = $mysqli->prepare("SELECT price FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $price = $result['price'];
        $total += $price * $qty;
        $details[] = ['product_id' => $id, 'quantity' => $qty, 'price' => $price];
    }

    // Lưu đơn hàng
    $stmt = $mysqli->prepare("INSERT INTO orders (name, phone, address, total, status, created_at, username) VALUES (?, ?, ?, ?, 'pending', NOW(), ?)");
    $stmt->bind_param("sssds", $name, $phone, $address, $total, $username);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Lưu chi tiết đơn hàng
    foreach ($details as $item) {
        $stmt2 = $mysqli->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }

    unset($_SESSION['cart']);
    echo "<div style='text-align:center;margin-top:50px'>
            <h2 style='color:green'>✅ Đặt hàng thành công!</h2>
            <p>Vui lòng chờ admin xác nhận.</p>
            <a href='my_orders.php' class='btn btn-primary'>Xem đơn hàng của tôi</a>
          </div>";
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Giỏ hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <h2 class="mb-4 text-center fw-bold text-primary">
    <i class="bi bi-cart4"></i> Giỏ hàng của bạn
  </h2>

  <?php if(empty($items)): ?>
    <div class="alert alert-info text-center shadow-sm p-4">
      <h5>🛒 Giỏ hàng trống</h5>
      <p>Bạn chưa thêm sản phẩm nào. Hãy bắt đầu mua sắm ngay!</p>
      <a href="index.php" class="btn btn-success">Tiếp tục mua hàng</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <!-- Danh sách sản phẩm -->
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white fw-bold">Sản phẩm trong giỏ</div>
          <div class="card-body p-0">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Sản phẩm</th>
                  <th class="text-center">Số lượng</th>
                  <th class="text-end">Thành tiền</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($items as $it): ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <img src="<?= !empty($it['image']) ? 'uploads/'.htmlspecialchars($it['image']) : 'https://via.placeholder.com/80' ?>" 
                             class="rounded me-3" style="height:70px;width:70px;object-fit:cover">
                        <div>
                          <div class="fw-semibold"><?=htmlspecialchars($it['name'])?></div>
                          <small class="text-muted"><?=number_format($it['price'],0,',','.')?> đ /sp</small>
                        </div>
                      </div>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-info text-dark fs-6"><?=intval($it['qty'])?></span>
                    </td>
                    <td class="text-end fw-semibold text-danger">
                      <?=number_format($it['sum'],0,',','.')?> đ
                    </td>
                    <td class="text-end">
                      <a class="btn btn-sm btn-outline-danger" href="cart.php?action=remove&id=<?=$it['id']?>">
                        <i class="bi bi-trash"></i> Xóa
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Thanh toán -->
      <!-- Thanh toán -->
<div class="col-lg-4">
  <div class="card shadow-sm">
    <div class="card-header bg-warning fw-bold">Thanh toán</div>
    <div class="card-body">
      <h5 class="mb-3">Tổng cộng: 
        <span class="text-danger fw-bold"><?=number_format($total,0,',','.')?> đ</span>
      </h5>

      <!-- Mã QR Admin -->
      <div class="mb-3 text-center">
        <h6>Quét QR để thanh toán</h6>
        <img src="uploads/momo_qr.png" alt="QR Admin" class="img-fluid rounded shadow-sm" style="max-width:200px">
        <p class="small text-muted mt-2">Sau khi chuyển khoản, vui lòng nhấn "Đặt hàng ngay".</p>
      </div>

      <form method="post">
        <div class="mb-2">
          <label class="form-label">Họ tên</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Số điện thoại</label>
          <input type="text" class="form-control" name="phone" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Địa chỉ nhận hàng</label>
          <textarea class="form-control" name="address" rows="2" required></textarea>
        </div>
        <button class="btn btn-success w-100 my-2">
          <i class="bi bi-bag-check"></i> Đặt hàng ngay
        </button>
      </form>
      <a class="btn btn-outline-secondary w-100 mt-2" href="cart.php?action=clear">
        <i class="bi bi-x-circle"></i> Xóa toàn bộ giỏ hàng
      </a>
    </div>
  </div>
</div>

    </div>
  <?php endif; ?>

</div>
</body>
</html>
