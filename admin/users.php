<?php
session_start();
require_once "../db.php";

// --- Kiểm tra quyền admin ---
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Đổi vai trò ---
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    if ($id > 0) {
        $stmt = $mysqli->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $newRole = ($result['role'] === 'admin') ? 'user' : 'admin';
            if ($id != $_SESSION['user']['id']) {
                $stmt2 = $mysqli->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt2->bind_param("si", $newRole, $id);
                $stmt2->execute();
            }
        }
        header("Location: users.php");
        exit;
    }
}

// --- Xóa người dùng ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0 && $id != $_SESSION['user']['id']) {
        $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: users.php");
    exit;
}

// --- Tìm kiếm & phân trang ---
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit  = 6; // số user/trang
$offset = ($page - 1) * $limit;

$where = "";
$params = [];
$paramTypes = "";

if ($search !== "") {
    $where = "WHERE username LIKE ?";
    $like = "%" . $search . "%";
    $params[] = $like;
    $paramTypes .= "s";
}

// --- Đếm tổng user ---
$sqlCount = "SELECT COUNT(*) as total FROM users $where";
$stmt = $mysqli->prepare($sqlCount);
if ($where) {
    $stmt->bind_param($paramTypes, ...$params);
}
$stmt->execute();
$totalUsers = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalUsers / $limit);

// --- Lấy danh sách user ---
$sql = "SELECT id, username, role FROM users $where ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $mysqli->prepare($sql);
if ($where) {
    $paramTypes .= "ii";
    $params[] = $limit;
    $params[] = $offset;
    $stmt->bind_param($paramTypes, ...$params);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin - Quản lý người dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: white;
      padding: 20px;
      position: fixed;
      left: 0; top: 0;
      width: 220px;
    }
    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px;
      margin-bottom: 8px;
      border-radius: 6px;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #0d6efd;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="mb-4">Admin Panel</h4>
    <a href="index.php">📦 Quản lý sản phẩm</a>
    <a href="orders.php">🛒 Quản lý đơn hàng</a>
    <a href="users.php" class="active">👤 Quản lý người dùng</a>
    <hr style="border-color: rgba(255,255,255,0.2)">
    <a href="../index.php">🏠 Trang chủ</a>
    <a href="../logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?')">🚪 Đăng xuất</a>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>👤 Quản lý người dùng</h2>
      <form method="get" class="d-flex" style="max-width:400px">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Tìm theo username">
        <button type="submit" class="btn btn-primary">Tìm</button>
      </form>
    </div>

    <table class="table table-bordered table-hover align-middle shadow-sm bg-white">
      <thead class="table-dark">
        <tr>
          <th width="5%">ID</th>
          <th width="40%">Tài khoản</th>
          <th width="15%">Vai trò</th>
          <th width="40%">Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($users)): ?>
          <tr><td colspan="4" class="text-center">Không tìm thấy người dùng nào.</td></tr>
        <?php else: ?>
          <?php foreach($users as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td><?= htmlspecialchars($u['username']) ?></td>
              <td>
                <?php if($u['role'] === 'admin'): ?>
                  <span class="badge bg-danger">Admin</span>
                <?php else: ?>
                  <span class="badge bg-primary">User</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if($u['id'] != $_SESSION['user']['id']): ?>
                  <a href="users.php?toggle=<?= $u['id'] ?>&search=<?= urlencode($search) ?>&page=<?= $page ?>" 
                     class="btn btn-sm btn-info"
                     onclick="return confirm('Bạn có chắc muốn đổi vai trò người này?')">
                     🔄 Đổi vai trò
                  </a>
                  <?php if($u['role'] !== 'admin'): ?>
                    <a href="users.php?delete=<?= $u['id'] ?>&search=<?= urlencode($search) ?>&page=<?= $page ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                       🗑 Xóa
                    </a>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="text-muted">--</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- Phân trang -->
    <nav>
      <ul class="pagination">
        <?php if ($page > 1): ?>
          <li class="page-item"><a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page-1 ?>">«</a></li>
        <?php endif; ?>
        <?php for ($i=1; $i<=$totalPages; $i++): ?>
          <li class="page-item <?= ($i==$page)?'active':'' ?>">
            <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <li class="page-item"><a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page+1 ?>">»</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</body>
</html>
