<?php
require_once '../connect.php';
require_once 'admin_check.php';

$page = $_GET['page'] ?? 'dashboard';

// Xử lý dữ liệu cho dashboard
if ($page === 'dashboard') {
  // Thống kê tổng quan
  $total_products = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM products"))['total'];
  $total_orders = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM orders"))['total'];
  $total_revenue = mysqli_fetch_assoc(mysqli_query($link, "SELECT SUM(total) AS total FROM orders"))['total'] ?? 0;
  $pending_orders = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Chờ duyệt'"))['total'];
  
  // Doanh thu hôm nay
  $today_revenue = mysqli_fetch_assoc(mysqli_query($link, "SELECT SUM(total) AS total FROM orders WHERE DATE(created_at) = CURDATE()"))['total'] ?? 0;
  
  // Sản phẩm sắp hết hàng 
  $low_stock_products = mysqli_query($link, "SELECT name, stock_quantity FROM products WHERE stock_quantity < 10 ORDER BY stock_quantity ASC LIMIT 5");
  
  // Đơn hàng gần đây 
  $recent_orders = mysqli_query($link, "SELECT id, fullname, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 5");
  
  // Doanh thu 7 ngày gần đây
  $weekly_revenue = mysqli_query($link, "SELECT DATE(created_at) as date, SUM(total) as revenue FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(created_at) ORDER BY date ASC");
}

// Xử lý dữ liệu cho từng trang
if ($page === 'sales') {
  $product_count = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM products"))['total'];
  $stock_count = mysqli_fetch_assoc(mysqli_query($link, "SELECT SUM(stock_quantity) AS total FROM products"))['total'];
  $low_stock_count = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM products WHERE stock_quantity < 10"))['total'];
}

if ($page === 'orders') {
  $orders_result = mysqli_query($link, "SELECT * FROM orders ORDER BY created_at DESC");
}

if ($page === 'doanhthu') {
  $selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
  
  // Doanh thu theo ngày
  $sql = "SELECT SUM(total) as total FROM orders WHERE DATE(created_at) = ?";
  $stmt = mysqli_prepare($link, $sql);
  mysqli_stmt_bind_param($stmt, "s", $selected_date);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($result);
  $daily_total = $data['total'] ?? 0;
  
  // Doanh thu theo tháng
  $current_month = date('Y-m', strtotime($selected_date));
  $sql_month = "SELECT SUM(total) as total FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ?";
  $stmt_month = mysqli_prepare($link, $sql_month);
  mysqli_stmt_bind_param($stmt_month, "s", $current_month);
  mysqli_stmt_execute($stmt_month);
  $result_month = mysqli_stmt_get_result($stmt_month);
  $data_month = mysqli_fetch_assoc($result_month);
  $monthly_total = $data_month['total'] ?? 0;
  
  // Số đơn hàng trong ngày
  $sql_count = "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = ?";
  $stmt_count = mysqli_prepare($link, $sql_count);
  mysqli_stmt_bind_param($stmt_count, "s", $selected_date);
  mysqli_stmt_execute($stmt_count);
  $result_count = mysqli_stmt_get_result($stmt_count);
  $data_count = mysqli_fetch_assoc($result_count);
  $order_count = $data_count['count'] ?? 0;
}

// Cấu hình trang
$pages = [
  'dashboard' => ['title' => '📋 Dashboard', 'content' => ''],
  'orders' => ['title' => '📦 Xử lý đơn hàng', 'content' => ''],
  'doanhthu' => ['title' => '📈 Thống kê doanh thu', 'content' => ''],
  'sales' => ['title' => '📊 Quản lý kho hàng', 'content' => '']
];

$current_page = $pages[$page] ?? ['title' => 'Trang không tồn tại', 'content' => ''];

// Lấy tên admin từ session
$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
    .dashboard-container { display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar {
      width: 250px; background: #f5e6f0; color: #333; padding: 20px;
      position: fixed; height: 100vh; border-right: 1px solid #e8d5e0;
    }
    .brand { text-align: center; font-weight: bold; font-size: 24px; margin-bottom: 30px; color: #333; }
    .sidebar-nav { list-style: none; }
    .sidebar-nav li a {
      display: block; padding: 12px 20px; color: #333; text-decoration: none;
      border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease;
    }
    .sidebar-nav li a:hover, .sidebar-nav li a.active {
      background: rgba(232, 213, 224, 0.6); color: #222; transform: translateX(5px);
    }

    /* Main Content */
    .main-content { flex: 1; margin-left: 250px; padding: 30px; }
    .main-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .main-content h1 { font-size: 24px; color: #333; margin: 0; }
    .user-greeting { display: flex; align-items: center; gap: 15px; font-size: 14px; color: #333; }
    .logout-link { display: inline-flex; align-items: center; text-decoration: none; margin-left: 10px; }
    .logout-link img { width: 24px; height: 24px; }

    /* Components */
    .placeholder { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .function-buttons { display: flex; gap: 20px; margin-bottom: 30px; }
    .function-buttons a {
      flex: 1; min-width: 220px; background: white; text-align: center; text-decoration: none;
      padding: 25px 20px; border-radius: 10px; color: #333; font-weight: 500;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;
    }
    .function-buttons a:hover { transform: translateY(-3px); background: #f5e6f0; }
    .function-buttons i { font-size: 22px; margin-bottom: 8px; display: block; color: #d16b86; }

    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .stat-card h4 { font-size: 15px; color: #666; margin-bottom: 10px; }
    .stat-card .value { font-size: 28px; font-weight: bold; color: #222; }
    .stat-card.revenue .value { color: #28a745; }
    .stat-card.orders .value { color: #007bff; }
    .stat-card.products .value { color: #ffc107; }
    .stat-card.pending .value { color: #dc3545; }

    /* Dashboard specific styles */
    .dashboard-content { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px; }
    .dashboard-section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .dashboard-section h3 { color: #333; margin-bottom: 20px; font-size: 18px; }
    .dashboard-section h3 i { color: #d16b86; margin-right: 8px; }
    
    .recent-orders-list, .low-stock-list { list-style: none; }
    .recent-orders-list li, .low-stock-list li { 
      padding: 12px 0; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; 
    }
    .recent-orders-list li:last-child, .low-stock-list li:last-child { border-bottom: none; }
    .order-info { display: flex; flex-direction: column; }
    .order-info strong { color: #333; }
    .order-info small { color: #666; font-size: 12px; }
    .order-status { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
    .order-status.pending { background: #fff3cd; color: #856404; }
    .order-status.completed { background: #d4edda; color: #155724; }
    .order-status.cancelled { background: #f8d7da; color: #721c24; }
    
    .stock-warning { color: #dc3545; font-weight: 500; }
    .stock-ok { color: #28a745; }

    .welcome-section { background: linear-gradient(135deg, #f5e6f0, #e8d5e0); padding: 30px; border-radius: 15px; margin-bottom: 30px; text-align: center; }
    .welcome-section h2 { color: #333; margin-bottom: 10px; font-size: 28px; }
    .welcome-section p { color: #666; font-size: 16px; }

    @media (max-width: 768px) {
      .sidebar { width: 100%; height: auto; position: relative; }
      .main-content { margin-left: 0; }
      .main-header { flex-direction: column; gap: 15px; }
      .dashboard-content { grid-template-columns: 1fr; }
      .stat-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    }
  </style>
</head>
<body>
<div class="dashboard-container">
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="brand">Daisy Flower</div>
    <ul class="sidebar-nav">
      <li><a href="?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="admin_quanlydonhang.php" class="<?= $page === 'orders' ? 'active' : '' ?>"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
      <li><a href="admin_revenue.php" class="<?= $page === 'doanhthu' ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
      <li><a href="?page=sales" class="<?= $page === 'sales' ? 'active' : '' ?>"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="main-header">
      <h1><?= $current_page['title'] ?></h1>
      <div class="user-greeting">
        <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
        <a href="admin_logout.php" class="logout-link">
          <img src="../images/logout.png" alt="Đăng xuất" />
        </a>
      </div>
    </div>

    <?php if ($page === 'dashboard'): ?>
      <div class="welcome-section">
        <h2>Chào mừng đến với Daisy Flower</h2>
        <p>Quản lý cửa hàng hoa của bạn một cách hiệu quả và dễ dàng</p>
      </div>
      
      <div class="stat-grid">
        <div class="stat-card revenue">
          <h4><i class="fas fa-coins"></i> Tổng doanh thu</h4>
          <div class="value"><?= number_format($total_revenue, 0, ',', '.') ?>đ</div>
        </div>
        <div class="stat-card orders">
          <h4><i class="fas fa-shopping-cart"></i> Tổng đơn hàng</h4>
          <div class="value"><?= number_format($total_orders) ?></div>
        </div>
        <div class="stat-card products">
          <h4><i class="fas fa-seedling"></i> Sản phẩm</h4>
          <div class="value"><?= number_format($total_products) ?></div>
        </div>
        <div class="stat-card pending">
          <h4><i class="fas fa-clock"></i> Đơn chờ xử lý</h4>
          <div class="value"><?= number_format($pending_orders) ?></div>
        </div>
      </div>

      <div class="dashboard-content">
        <div class="dashboard-section">
          <h3><i class="fas fa-shopping-bag"></i> Đơn hàng gần đây</h3>
          <ul class="recent-orders-list">
            <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
              <li>
                <div class="order-info">
                  <strong>#<?= $order['id'] ?> - <?= htmlspecialchars($order['fullname']) ?></strong>
                  <small><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small>
                </div>
                <div>
                  <span class="order-status <?= strtolower(str_replace(' ', '-', $order['status'])) ?>"><?= $order['status'] ?></span>
                  <div style="font-weight: bold; color: #28a745; margin-top: 5px;">
                    <?= number_format($order['total'], 0, ',', '.') ?>đ
                  </div>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>

        <div class="dashboard-section">
          <h3><i class="fas fa-exclamation-triangle"></i> Sản phẩm sắp hết hàng</h3>
          <ul class="low-stock-list">
            <?php while ($product = mysqli_fetch_assoc($low_stock_products)): ?>
              <li>
                <div>
                  <strong><?= htmlspecialchars($product['name']) ?></strong>
                </div>
                <div class="<?= $product['stock_quantity'] < 5 ? 'stock-warning' : 'stock-ok' ?>">
                  <?= $product['stock_quantity'] ?> sản phẩm
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>

      <div class="dashboard-section" style="margin-top: 30px;">
        <h3><i class="fas fa-chart-area"></i> Doanh thu hôm nay</h3>
        <div style="font-size: 32px; font-weight: bold; color: #28a745; text-align: center; padding: 20px;">
          <?= number_format($today_revenue, 0, ',', '.') ?>đ
        </div>
        <p style="text-align: center; color: #666; margin-top: 10px;">
          Cập nhật lúc <?= date('H:i d/m/Y') ?>
        </p>
      </div>

    <?php elseif ($page === 'sales'): ?>
      <div class="function-buttons">
        <a href="admin_inventory.php"><i class="fas fa-list"></i>Danh sách sản phẩm</a>
        <a href="admin_import.php"><i class="fas fa-truck-loading"></i>Nhập hàng mới</a>
      </div>
      <div class="stat-grid">
        <div class="stat-card"><h4>Tổng sản phẩm</h4><div class="value"><?= number_format($product_count) ?></div></div>
        <div class="stat-card"><h4>Tổng tồn kho</h4><div class="value"><?= number_format($stock_count) ?></div></div>
        <div class="stat-card"><h4>Sắp hết hàng</h4><div class="value"><?= number_format($low_stock_count) ?></div></div>
      </div>
    <?php else: ?>
      <div class="placeholder">
        <?= $current_page['content'] ?>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>