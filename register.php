<?php
// register.php
session_start();
require_once 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    // Kiểm tra dữ liệu
    if ($username === '' || $password === '' || $confirm === '') {
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }
    if ($password !== $confirm) {
        $errors[] = "Mật khẩu xác nhận không khớp.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }

    if (empty($errors)) {
        // Kiểm tra trùng username
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Tên đăng nhập đã tồn tại.";
        } else {
            // Lưu mật khẩu thô
            $stmt = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $stmt->bind_param("ss", $username, $password);

            if ($stmt->execute()) {
                // Đăng nhập luôn
                $_SESSION['user'] = [
                    'id'       => $stmt->insert_id,
                    'username' => $username,
                    'role'     => 'user'
                ];
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Có lỗi xảy ra, vui lòng thử lại.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng ký tài khoản</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f2f5;
    }
    .register-card {
      max-width: 450px;
      margin: 50px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="register-card">
    <h3 class="text-center mb-4">Đăng ký tài khoản</h3>

    <?php foreach($errors as $e): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Tên đăng nhập</label>
        <input name="username" class="form-control" required minlength="3" maxlength="50" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input name="password" type="password" class="form-control" required minlength="6">
      </div>
      <div class="mb-3">
        <label class="form-label">Nhập lại mật khẩu</label>
        <input name="confirm" type="password" class="form-control" required minlength="6">
      </div>
      <button class="btn btn-primary w-100">Đăng ký</button>
      <div class="text-center mt-3">
        <a href="login.php">Đã có tài khoản? Đăng nhập</a>
      </div>
    </form>
  </div>
</body>
</html>
