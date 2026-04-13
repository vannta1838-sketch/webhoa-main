<?php
require_once '../connect.php';
require_once 'admin_check.php'; 

if (!isset($_GET['id'])) {
  die("Thiếu ID sản phẩm!");
}

$product_id = intval($_GET['id']);

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $new_quantity = intval($_POST['stock_quantity']);
  if (mysqli_query($link, "UPDATE products SET stock_quantity = $new_quantity WHERE id = $product_id")) {
    header("Location: admin_inventory.php");
    exit;
  }
  die("Lỗi cập nhật!");
}

// Lấy thông tin sản phẩm
$result = mysqli_query($link, "SELECT * FROM products WHERE id = $product_id");
$product = mysqli_fetch_assoc($result);
if (!$product) {
  die("Không tìm thấy sản phẩm!");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Cập nhật tồn kho | Admin</title>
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
    .main-content { flex: 1; margin-left: 250px; padding: 40px; }
    .form-box {
      max-width: 500px; margin: auto; padding: 30px; background: #fff;
      border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .form-box h2 { text-align: center; color: #333; margin-bottom: 25px; }
    .product-info { text-align: center; margin-bottom: 20px; }
    .product-info img { width: 100px; border-radius: 8px; margin-bottom: 10px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
    input[type="number"] {
      width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 20px;
    }
    button {
      display: block; width: 100%; padding: 12px; border: none; border-radius: 8px;
      background-color: #d16b86; color: white; font-size: 15px; font-weight: bold;
      cursor: pointer; transition: 0.3s;
    }
    button:hover {
      background-color: #c55a7a; transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(209, 107, 134, 0.3);
    }

    @media (max-width: 768px) {
      .sidebar { width: 100%; height: auto; position: relative; }
      .main-content { margin-left: 0; padding: 20px; }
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
        <li><a href="admin_dashboard.php?page=orders"><i class="fas fa-box"></i> Xử lý đơn hàng</a></li>
        <li><a href="admin_dashboard.php?page=doanhthu"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
        <li><a href="admin_dashboard.php?page=sales" class="active"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
      </ul>
    </div>

    <!-- Main content -->
    <div class="main-content">
      <div class="form-box">
        <div class="product-info">
          <img src="../images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
          <h2>Cập nhật tồn kho: <?= $product['name'] ?></h2>
        </div>
        <form method="POST">
          <label for="stock_quantity">Số lượng tồn mới:</label>
          <input type="number" name="stock_quantity" id="stock_quantity" 
                 value="<?= $product['stock_quantity'] ?>" min="0" required>
          <button type="submit"><i class="fas fa-save"></i> Lưu thay đổi</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>