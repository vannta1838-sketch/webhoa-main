<?php
require_once '../connect.php';
require_once 'admin_check.php';

$message = "";

// Xử lý form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {
        mysqli_query($link, "INSERT INTO imports () VALUES ()");
        $import_id = mysqli_insert_id($link);
        
        mysqli_query($link, "INSERT INTO import_details (import_id, product_id, quantity) VALUES ($import_id, $product_id, $quantity)");
        mysqli_query($link, "UPDATE products SET stock_quantity = stock_quantity + $quantity WHERE id = $product_id");
        
        $message = "Nhập hàng thành công!";
    } else {
        $message = "Số lượng phải lớn hơn 0!";
    }
}

$products = mysqli_query($link, "SELECT id, name FROM products ORDER BY name");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập hàng - Daisy Flower</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #d16b86;
            --primary-light: #f5e6f0;
            --text: #333;
            --bg: #f4f6f9;
            --white: #fff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); }
        
        .dashboard { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px; background: var(--primary-light); padding: 20px;
            position: fixed; height: 100vh; border-right: 1px solid #e8d5e0;
        }
        .brand { text-align: center; font-weight: bold; font-size: 24px; margin-bottom: 30px; color: var(--text); }
        .nav { list-style: none; }
        .nav a {
            display: block; padding: 12px 20px; color: var(--text); text-decoration: none;
            border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease;
        }
        .nav a:hover, .nav a.active { background: rgba(232, 213, 224, 0.6); transform: translateX(5px); }
        
        /* Main */
        .main { flex: 1; margin-left: 250px; padding: 40px; }
        .form-container {
            max-width: 500px; margin: auto; background: var(--white); padding: 30px;
            border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .form-container h2 { text-align: center; margin-bottom: 25px; color: var(--text); }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--text); }
        select, input {
            width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;
            font-size: 14px;
        }
        
        .btn {
            width: 100%; padding: 12px; background: var(--primary); border: none;
            border-radius: 8px; color: var(--white); font-size: 15px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }
        .btn:hover { background: #c55a7a; transform: translateY(-2px); }
        
        .message { text-align: center; margin-top: 20px; color: #28a745; font-weight: 600; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="brand">Daisy Flower</div>
            <ul class="nav">
                <li><a href="admin_dashboard.php?page=dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="admin_dashboard.php?page=orders"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
                <li><a href="admin_dashboard.php?page=doanhthu"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
                <li><a href="admin_dashboard.php?page=sales" class="active"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
            </ul>
        </div>

        <!-- Main -->
        <div class="main">
            <div class="form-container">
                <h2>📥 Tạo phiếu nhập hàng</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="product_id">Sản phẩm:</label>
                        <select name="product_id" id="product_id" required>
                            <option value="">-- Chọn sản phẩm --</option>
                            <?php while ($row = mysqli_fetch_assoc($products)): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Số lượng nhập:</label>
                        <input type="number" name="quantity" id="quantity" min="1" required>
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-plus"></i> Nhập hàng
                    </button>
                </form>
                
                <?php if ($message): ?>
                    <div class="message"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>