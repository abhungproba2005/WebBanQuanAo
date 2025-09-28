<?php
session_start();
require_once 'db.php';

// Lấy sản phẩm
$stmt = $mysqli->prepare("SELECT id,name,description,price,image FROM products ORDER BY created_at DESC");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>LeeHung Store - Thời trang chất lượng</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; font-family: "Segoe UI", sans-serif; }
    .navbar {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
    }
    .hero {
      background: url('https://picsum.photos/1200/400?fashion') center/cover no-repeat;
      border-radius: 15px;
      color: white;
      padding: 90px 20px;
      text-align: center;
      margin-bottom: 40px;
      position: relative;
      overflow: hidden;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.45);
      border-radius: 15px;
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero-content h1 { font-size: 2.8rem; }
    .hero-content .btn {
      margin-top: 15px;
      padding: 10px 20px;
      font-size: 1.1rem;
      border-radius: 30px;
    }
    .card-product {
      border-radius:15px;
      overflow:hidden;
      transition: all .25s;
      border: none;
      box-shadow: 0 5px 15px rgba(0,0,0,.1);
    }
    .card-product:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0,0,0,.15);
    }
    .price { color:#e63946; font-weight:700; font-size:1.1rem; }
    footer {
      margin-top:50px;
      background:#212529;
      color:#ccc;
      padding:40px 0;
    }
    footer a {
      color:#0d6efd;
      text-decoration:none;
    }
    footer a:hover {
      text-decoration:underline;
    }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-bag-heart-fill me-2"></i>LeeHung Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link" href="cart.php"><i class="bi bi-cart"></i> Giỏ (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>
          </li>
          <?php if(isset($_SESSION['user'])): ?>
            <li class="nav-item"><a class="nav-link" href="my_orders.php"><i class="bi bi-box-seam"></i> Đơn hàng</a></li>
          <?php endif; ?>
        <?php endif; ?>

        <?php if(!isset($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i> Đăng ký</a></li>
        <?php else: ?>
          <?php if($_SESSION['user']['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="admin/index.php"><i class="bi bi-speedometer2"></i> Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link text-warning">👋 <?=htmlspecialchars($_SESSION['user']['username'])?></a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero section -->
<div class="container">
  <div class="hero">
    <div class="hero-content">
      <h1 class="fw-bold">Khám phá phong cách của bạn</h1>
      <p class="lead">Sản phẩm thời trang mới nhất, giá tốt nhất, giao hàng toàn quốc.</p>
      <a href="#products" class="btn btn-warning fw-bold"><i class="bi bi-arrow-down-circle"></i> Xem ngay</a>
    </div>
  </div>

  <!-- Danh sách sản phẩm -->
  <h2 class="mb-4" id="products">🛍️ Sản phẩm mới</h2>
  <div class="row g-4">
    <?php if(empty($products)): ?>
      <div class="col-12"><div class="alert alert-info">Chưa có sản phẩm nào.</div></div>
    <?php endif; ?>

    <?php foreach($products as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card card-product h-100">
          <img src="<?= !empty($p['image']) ? 'uploads/' . htmlspecialchars($p['image']) : 'https://via.placeholder.com/400x300?text=No+Image' ?>" 
               class="card-img-top" style="height:220px;object-fit:cover">
          <div class="card-body text-center d-flex flex-column">
            <h6 class="card-title"><?=htmlspecialchars($p['name'])?></h6>
            <p class="text-muted small flex-grow-1"><?=htmlspecialchars(mb_substr($p['description'],0,50))?>...</p>
            <div class="price mb-2"><?=number_format($p['price'],0,',','.')?> đ</div>
            <div>
              <?php if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'): ?>
                <a href="cart.php?action=add&id=<?=$p['id']?>" class="btn btn-sm btn-success"><i class="bi bi-cart-plus"></i></a>
              <?php endif; ?>
              <a href="product.php?id=<?=$p['id']?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Xem</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; <?=date('Y')?> LeeHung Shop</p>
    <p>Liên hệ admin: 
      <a href="https://www.facebook.com/lee.xuaan.huwng.01.11.05" target="_blank"><i class="bi bi-facebook"></i> Facebook</a> | 
      <a href="mailto:lexuanhung01112005@gmail.com"><i class="bi bi-envelope"></i> Email</a> | 
      <i class="bi bi-telephone"></i> 0348-792-142
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
