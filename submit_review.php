<?php
require_once 'db.php';
if (!isset($_SESSION['user'])) die("Bạn phải đăng nhập!");

// Nhận dữ liệu
$product_id = intval($_POST['product_id'] ?? 0);
$rating = intval($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if ($product_id > 0 && $rating >= 1 && $rating <= 5 && $comment !== '') {
    $stmt = $mysqli->prepare("INSERT INTO reviews(product_id, user_id, rating, comment) VALUES (?,?,?,?)");
    $stmt->bind_param("iiis", $product_id, $_SESSION['user']['id'], $rating, $comment);
    $stmt->execute();
}

header("Location: product.php?id=$product_id");
exit;
