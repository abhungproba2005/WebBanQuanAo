<?php
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Bạn không có quyền!");
}

$id = $_GET['id'];
$product = $mysqli->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $desc  = $_POST['description'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image']['name'];
        $target = "../uploads/" . basename($img);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $img = $product['image'];
    }

    $stmt = $mysqli->prepare("UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssdsi", $name, $desc, $price, $img, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Sửa sản phẩm</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea class="form-control" name="description"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <div class="mb-3">
      <label>Giá</label>
      <input class="form-control" type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Ảnh hiện tại</label><br>
      <img src="../uploads/<?= $product['image'] ?>" width="100"><br><br>
      <input class="form-control" type="file" name="image">
    </div>
    <button class="btn btn-primary">Cập nhật</button>
    <a href="index.php" class="btn btn-secondary">Hủy</a>
  </form>
</body>
</html>
