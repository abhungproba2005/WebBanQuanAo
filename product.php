<?php
require_once 'db.php';

// Lấy thông tin sản phẩm
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    if (!$product) die("Không tìm thấy sản phẩm!");
} else {
    die("Không có sản phẩm!");
}

// Lấy đánh giá sản phẩm
$stmt = $mysqli->prepare("SELECT r.*, u.username 
                          FROM reviews r 
                          JOIN users u ON r.user_id = u.id 
                          WHERE r.product_id = ? 
                          ORDER BY r.created_at DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$reviews = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <p><b>Giá:</b> <?php echo number_format($product['price'],0,",","."); ?> VNĐ</p>
    <p><b>Mô tả:</b> <?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" width="250" class="mb-3">

    <hr>
    <h3>Đánh giá sản phẩm</h3>

    <!-- Hiển thị danh sách đánh giá -->
    <?php while ($r = $reviews->fetch_assoc()): ?>
        <div class="border p-2 mb-2">
            <b><?php echo htmlspecialchars($r['username']); ?></b>
            <span class="text-warning">
                <?php for($i=1;$i<=5;$i++): ?>
                    <?php echo $i <= $r['rating'] ? "★" : "☆"; ?>
                <?php endfor; ?>
            </span>
            <p><?php echo nl2br(htmlspecialchars($r['comment'])); ?></p>
            <small><?php echo $r['created_at']; ?></small>
        </div>
    <?php endwhile; ?>

    <!-- Form gửi đánh giá -->
    <?php if (isset($_SESSION['user'])): ?>
        <form method="post" action="submit_review.php" class="mt-3">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="mb-2">
                <label>Chọn số sao:</label>
                <select name="rating" class="form-select" style="width:120px">
                    <option value="5">★★★★★ (5)</option>
                    <option value="4">★★★★☆ (4)</option>
                    <option value="3">★★★☆☆ (3)</option>
                    <option value="2">★★☆☆☆ (2)</option>
                    <option value="1">★☆☆☆☆ (1)</option>
                </select>
            </div>
            <div class="mb-2">
                <textarea name="comment" class="form-control" placeholder="Viết đánh giá..." required></textarea>
            </div>
            <button class="btn btn-primary">Gửi đánh giá</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Đăng nhập</a> để viết đánh giá.</p>
    <?php endif; ?>

</body>
</html>
