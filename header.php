<?php
// Kiểm tra nếu session chưa được khởi tạo thì tiến hành khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Thanh thông báo chạy ngang trên đầu trang -->
<div class="topbar">
  <marquee direction="left" behavior="scroll" scrollamount="5" bgcolor="#000" style="color: white; padding: 8px;">
    Chào hè rực rỡ – Gửi trao yêu thương qua từng sắc hoa, giảm ngay đến 10% cho mọi đơn hàng!
  </marquee>
</div>

<!-- Phần tiêu đề và menu chính của website -->
<header class="navbar">
  <div class="nav-left">
    <h1 class="logo">Daisy Flower</h1>
  </div>

  <!-- Menu điều hướng chính giữa trang -->
  <nav class="nav-center">
      <a href="index.php">Trang Chủ</a>
      <a href="about.php">Giới Thiệu</a>
      <a href="product.php">Sản Phẩm</a>

      <!-- Nếu người dùng đã đăng nhập thì hiển thị mục Đơn Hàng -->
      <?php if (isset($_SESSION['username'])): ?>
        <a href="quanlydonhang.php">Đơn Hàng</a>
      <?php endif; ?>

      <a href="contact.php">Liên Hệ</a>
      <a href="policy.php">Chính Sách</a>
  </nav>

  <!-- Các biểu tượng chức năng bên phải: tìm kiếm, giỏ hàng, đăng nhập -->
  <div class="icons">

    <!-- Ô tìm kiếm sản phẩm -->
    <form class="search-box" action="product.php" method="get">
      <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." />
      <button type="submit"><img src="images/search-icon.png" alt="Tìm" /></button>
    </form>

    <!-- Biểu tượng giỏ hàng với số lượng sản phẩm đang có -->
    <a href="cart.php" style="position: relative;">
      <img src="images/grocery-store.png" alt="Giỏ hàng">
      <span class="cart-count" id="cart-count">
        <?php
        // Tính tổng số sản phẩm trong giỏ hàng
        $count = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $qty) {
                $count += $qty;
            }
        }
        echo $count; // Hiển thị tổng số
        ?>
      </span>
    </a>

    <!-- Nếu đã đăng nhập, hiển thị lời chào và nút đăng xuất -->
    <?php if (isset($_SESSION['username'])): ?>
      <span style="color:black; margin-left: 10px;">
        Xin chào, <strong><?php echo $_SESSION['username']; ?></strong>
      </span>
      <a href="logout.php" style="margin-left: 10px;">
        <img src="images/logout.png" alt="Đăng xuất" style="width:24px; vertical-align: middle;" />
      </a>
    <?php else: ?>
      <!-- Nếu chưa đăng nhập, hiển thị biểu tượng đăng nhập -->
      <a href="login.php">
        <img src="images/user.png" alt="Đăng nhập" />
      </a>
    <?php endif; ?>
  </div>
</header>
