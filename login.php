<?php
// login.php
session_start();
require_once 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $mysqli->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();

        if ($r && $password === $r['password']) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $r['id'],
                'username' => $r['username'],
                'role' => $r['role']
            ];
            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Sai tên đăng nhập hoặc mật khẩu.";
        }
    } else {
        $error = "⚠️ Vui lòng nhập tên đăng nhập và mật khẩu.";
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng nhập</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Segoe UI", sans-serif;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 6px 20px rgba(0,0,0,.15);
      width: 100%;
      max-width: 400px;
    }
    .card-header {
      background: #0d6efd;
      color: #fff;
      border-radius: 1rem 1rem 0 0;
      text-align: center;
      padding: 1.5rem;
    }
    .card-header h3 {
      margin: 0;
      font-weight: bold;
    }
    .form-control {
      border-radius: .5rem;
      padding: .6rem .8rem;
    }
    .btn-primary {
      border-radius: .5rem;
      padding: .6rem;
      width: 100%;
      font-weight: 600;
    }
    .btn-link {
      text-decoration: none;
      font-size: .9rem;
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header">
    <h3>🔑 Đăng nhập</h3>
  </div>
  <div class="card-body p-4">
    <?php if($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="👤 Tên đăng nhập" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="🔒 Mật khẩu" required>
      </div>
      <button type="submit" class="btn btn-primary">Đăng nhập</button>
    </form>

    <div class="text-center mt-3">
      <a href="register.php" class="btn-link">Chưa có tài khoản? Đăng ký</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
