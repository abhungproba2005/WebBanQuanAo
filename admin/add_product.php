<?php
session_start();
require '../db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    // Nếu không phải admin thì đưa về trang khách hàng
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = trim($_POST['name']);
    $desc  = trim($_POST['description']);
    $price = floatval($_POST['price']);

    // Upload ảnh
    $img = $_FILES['image']['name'];
    $target = "../uploads/" . basename($img);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    // Thêm vào database
    $stmt = $mysqli->prepare("INSERT INTO products(name, description, price, image) VALUES (?,?,?,?)");
    $stmt->bind_param("ssds", $name, $desc, $price, $img);
    $stmt->execute();

    header("Location: index.php"); // quay về danh sách sản phẩm
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm sản phẩm - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Thêm sản phẩm (Admin)</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input class="form-control" name="name" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea class="form-control" name="description"></textarea>
    </div>
    <div class="mb-3">
      <label>Giá</label>
      <input class="form-control" type="number" step="0.01" name="price" required>
    </div>
    <div class="mb-3">
      <label>Ảnh</label>
      <input class="form-control" type="file" name="image" required>
    </div>
    <button class="btn btn-success">Thêm sản phẩm</button>
    <a href="index.php" class="btn btn-secondary">Hủy</a>
  </form>
</body>
</html>
