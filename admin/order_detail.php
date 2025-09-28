<?php
session_start();
require '../db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Bạn không có quyền truy cập!");
}

$order_id = intval($_GET['id'] ?? 0);

// Lấy thông tin đơn hàng
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Đơn hàng không tồn tại!");
}

// Duyệt đơn hàng
if (isset($_POST['confirm'])) {
    $mysqli->query("UPDATE orders SET status='confirmed' WHERE id=$order_id");
    $order['status'] = 'confirmed';
}

// Xác nhận đã nhận tiền
if (isset($_POST['paid'])) {
    $mysqli->query("UPDATE orders SET status='paid' WHERE id=$order_id");
    $order['status'] = 'paid';
}

// Hủy đơn hàng
if (isset($_POST['cancel'])) {
    $mysqli->query("UPDATE orders SET status='canceled' WHERE id=$order_id");
    $order['status'] = 'canceled';
}

// Lấy sản phẩm trong đơn (JOIN với products để lấy tên và ảnh)
$stmt_items = $mysqli->prepare(
    "SELECT od.*, p.name as product_name, p.image as product_image 
     FROM order_details od 
     JOIN products p ON od.product_id = p.id 
     WHERE od.order_id=?"
);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết đơn hàng #<?= $order_id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Đơn hàng #<?= $order_id ?></h2>
<p><b>Khách hàng:</b> <?= htmlspecialchars($order['name']) ?></p>
<p><b>SĐT:</b> <?= htmlspecialchars($order['phone']) ?></p>
<p><b>Địa chỉ:</b> <?= htmlspecialchars($order['address']) ?></p>
<p><b>Tổng tiền:</b> <?= number_format($order['total'],0,',','.') ?> VNĐ</p>
<p><b>Trạng thái:</b>
    <?php
        if ($order['status'] == 'pending') {
            echo "<span class='badge bg-warning'>Chờ duyệt</span>";
        } elseif ($order['status'] == 'confirmed') {
            echo "<span class='badge bg-primary'>Chờ thanh toán</span>";
        } elseif ($order['status'] == "paid") {
            echo "<span class='badge bg-success'>Đã thành công</span>";
        } else {
            echo "<span class='badge bg-danger'>Đã hủy</span>";
        }
    ?>
</p>

<h4>Sản phẩm</h4>
<table class="table table-bordered">
    <tr>
        <th>Ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
    </tr>
    <?php while ($item = $items->fetch_assoc()) { ?>
    <tr>
        <td>
            <img src="../uploads/<?= htmlspecialchars($item['product_image']) ?>" style="height:50px;width:50px;object-fit:cover;">
        </td>
        <td><?= htmlspecialchars($item['product_name']) ?></td>
        <td><?= number_format($item['price'],0,',','.') ?> VNĐ</td>
        <td><?= $item['quantity'] ?></td>
        <td><?= number_format($item['price']*$item['quantity'],0,',','.') ?> VNĐ</td>
    </tr>
    <?php } ?>
</table>

<form method="post">
    <?php if ($order['status'] == 'pending') { ?>
        <button name="confirm" class="btn btn-success">Duyệt đơn</button>
        <button name="cancel" class="btn btn-danger">Hủy đơn</button>
    <?php } elseif ($order['status'] == 'confirmed') { ?>
        <button name="paid" class="btn btn-primary">Xác nhận đã nhận tiền</button>
        <button name="cancel" class="btn btn-danger">Hủy đơn</button>
    <?php } ?>
    <a href="orders.php" class="btn btn-secondary">Quay lại</a>
</form>
</body>
</html>