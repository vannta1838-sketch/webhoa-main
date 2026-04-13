<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Đăng nhập - Daisy Flower</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>

  <?php include("header.php"); ?>

  <section class="login">
    <h2>Đăng nhập</h2>
    <form action="xl_login.php" method="post">
      <input type="text" name="username" placeholder="Tên đăng nhập" required />
      <input type="password" name="password" placeholder="Mật khẩu" required />
      <button type="submit">Đăng nhập</button>
    </form>
    <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
  </section>

<?php include("footer.php"); ?>

</body>
</html>
