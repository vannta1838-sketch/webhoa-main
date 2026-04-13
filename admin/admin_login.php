<?php
session_start();

// Nếu đã đăng nhập admin, chuyển hướng về dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

require_once '../connect.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Truy vấn kiểm tra admin
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='admin'";
    $result = mysqli_query($link, $query);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // Thiết lập session cho admin
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['fullname'];
        $_SESSION['role'] = 'admin';
        
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Sai tài khoản hoặc không có quyền truy cập.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập Admin</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="login">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
      <p style="color:red"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Tài khoản" required>
      <input type="password" name="password" placeholder="Mật khẩu" required>
      <button type="submit">Đăng nhập</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">
      <a href="../index.php">← Về trang chủ</a>
    </p>
  </div>
</body>
</html>