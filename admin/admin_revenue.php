<?php
require_once '../connect.php';
require_once 'admin_check.php';

// Lấy ngày được chọn
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Truy vấn doanh thu theo ngày
$sql = "SELECT SUM(total) as total FROM orders WHERE DATE(created_at) = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $selected_date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
$daily_total = $data['total'] ?? 0;

// Truy vấn doanh thu theo tháng
$current_month = date('Y-m', strtotime($selected_date));
$sql_month = "SELECT SUM(total) as total FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ?";
$stmt_month = mysqli_prepare($link, $sql_month);
mysqli_stmt_bind_param($stmt_month, "s", $current_month);
mysqli_stmt_execute($stmt_month);
$result_month = mysqli_stmt_get_result($stmt_month);
$data_month = mysqli_fetch_assoc($result_month);
$monthly_total = $data_month['total'] ?? 0;

// Thống kê tổng số đơn hàng trong ngày
$sql_count = "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = ?";
$stmt_count = mysqli_prepare($link, $sql_count);
mysqli_stmt_bind_param($stmt_count, "s", $selected_date);
mysqli_stmt_execute($stmt_count);
$result_count = mysqli_stmt_get_result($stmt_count);
$data_count = mysqli_fetch_assoc($result_count);
$order_count = $data_count['count'] ?? 0;

// Lấy tên admin từ session
$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thống kê doanh thu</title>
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
    .main-content h2 { font-size: 24px; color: #333; margin: 0; }
    .user-greeting { display: flex; align-items: center; gap: 15px; font-size: 14px; color: #333; }
    .logout-link { display: inline-flex; align-items: center; text-decoration: none; margin-left: 10px; }
    .logout-link img { width: 24px; height: 24px; }

    /* Date Filter */
    .filter-section {
      background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      margin-bottom: 30px;
    }
    .filter-section h3 { margin-bottom: 15px; color: #333; font-size: 18px; }
    .date-filter { display: flex; align-items: center; gap: 15px; }
    .date-filter label { font-weight: 500; color: #555; }
    .date-filter input[type="date"] {
      padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;
    }
    .btn-filter {
      padding: 8px 20px; background: #d16b86; color: white; border: none;
      border-radius: 6px; cursor: pointer; font-size: 14px; transition: 0.3s;
    }
    .btn-filter:hover { background: #c2185b; }

    /* Stats Grid */
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .stat-card h4 { font-size: 15px; color: #666; margin-bottom: 10px; }
    .stat-card .value { font-size: 28px; font-weight: bold; color: #222; }
    .stat-card .subtext { font-size: 13px; color: #888; margin-top: 5px; }

    .revenue-highlight { background: linear-gradient(135deg, #d16b86, #f48fb1); color: white; }
    .revenue-highlight h4, .revenue-highlight .subtext { color: rgba(255,255,255,0.9); }
    .revenue-highlight .value { color: white; }

    @media (max-width: 768px) {
      .sidebar { width: 100%; height: auto; position: relative; }
      .main-content { margin-left: 0; }
      .main-header { flex-direction: column; gap: 15px; }
      .date-filter { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="brand">Daisy Flower</div>
      <ul class="sidebar-nav">
        <li><a href="admin_dashboard.php?page=dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="admin_dashboard.php?page=orders"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
        <li><a href="admin_dashboard.php?page=doanhthu" class="active"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
        <li><a href="admin_dashboard.php?page=sales"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="main-header">
        <h2>📈 Thống kê doanh thu</h2>
        <div class="user-greeting">
          <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
          <a href="admin_logout.php" class="logout-link">
            <img src="../images/logout.png" alt="Đăng xuất" />
          </a>
        </div>
      </div>
      
      <!-- Date Filter Section -->
      <div class="filter-section">
        <h3><i class="fas fa-calendar-alt"></i> Chọn ngày thống kê</h3>
        <form method="GET" class="date-filter">
          <label for="date">Ngày:</label>
          <input type="date" id="date" name="date" value="<?= htmlspecialchars($selected_date) ?>">
          <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i> Xem thống kê
          </button>
        </form>
      </div>

      <!-- Revenue Stats -->
      <div class="stat-grid">
        <div class="stat-card revenue-highlight">
          <h4>Doanh thu ngày <?= date('d/m/Y', strtotime($selected_date)) ?></h4>
          <div class="value"><?= number_format($daily_total) ?>đ</div>
          <div class="subtext">Tổng doanh thu trong ngày</div>
        </div>
        
        <div class="stat-card">
          <h4>Số đơn hàng</h4>
          <div class="value"><?= number_format($order_count) ?></div>
          <div class="subtext">Đơn hàng trong ngày <?= date('d/m/Y', strtotime($selected_date)) ?></div>
        </div>
        
        <div class="stat-card">
          <h4>Doanh thu tháng <?= date('m/Y', strtotime($selected_date)) ?></h4>
          <div class="value"><?= number_format($monthly_total) ?>đ</div>
          <div class="subtext">Tổng doanh thu cả tháng</div>
        </div>
        
        <div class="stat-card">
          <h4>Trung bình/đơn</h4>
          <div class="value"><?= $order_count > 0 ? number_format($daily_total / $order_count) : 0 ?>đ</div>
          <div class="subtext">Giá trị trung bình mỗi đơn hàng</div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>