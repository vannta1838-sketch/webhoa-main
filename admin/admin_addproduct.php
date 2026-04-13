<?php
require_once '../connect.php';
require_once 'admin_check.php';

$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = mysqli_prepare($link, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_inventory.php");
    exit;
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];
    $target = "../images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $stmt = mysqli_prepare($link, "INSERT INTO products (name, price, stock_quantity, image, category_id) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdisi", $name, $price, $stock_quantity, $image, $category_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin_inventory.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm - Daisy Flower</title>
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
        .main { flex: 1; margin-left: 250px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h2 { font-size: 24px; color: var(--text); }
        .user-info { display: flex; align-items: center; gap: 15px; font-size: 14px; color: var(--text); }
        .logout { display: flex; align-items: center; text-decoration: none; margin-left: 10px; }
        .logout img { width: 24px; height: 24px; }
        
        /* Form Container */
        .form-container {
            background: var(--white); padding: 30px;
            border-radius: var(--radius); box-shadow: var(--shadow);
            max-width: 600px; margin: 0 auto;
        }
        
        .form-title { 
            font-size: 20px; color: var(--text); margin-bottom: 25px; 
            text-align: center; font-weight: 600;
        }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; margin-bottom: 8px; font-weight: 500; 
            color: var(--text); font-size: 14px;
        }
        
        .form-group input[type="text"], 
        .form-group input[type="number"], 
        .form-group input[type="file"] {
            width: 100%; padding: 12px; border: 1px solid #ddd; 
            border-radius: 6px; font-size: 14px; transition: 0.3s;
        }
        
        .form-group input:focus {
            outline: none; border-color: var(--primary); 
            box-shadow: 0 0 0 2px rgba(209, 107, 134, 0.1);
        }
        
        .form-actions { 
            display: flex; gap: 10px; justify-content: center; 
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 24px; border: none; border-radius: 6px; 
            font-size: 14px; cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: 0.3s;
        }
        
        .btn-primary {
            background: var(--primary); color: var(--white);
        }
        .btn-primary:hover { background: #c2185b; }
        
        .btn-secondary {
            background: #6c757d; color: var(--white);
        }
        .btn-secondary:hover { background: #5a6268; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; padding: 20px; }
            .header { flex-direction: column; gap: 15px; }
            .form-container { padding: 20px; }
            .form-actions { flex-direction: column; }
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
            <div class="header">
                <h2>➕ Thêm sản phẩm mới</h2>
                <div class="user-info">
                    <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                    <a href="admin_logout.php" class="logout">
                        <img src="../images/logout.png" alt="Đăng xuất" />
                    </a>
                </div>
            </div>
            
            <div class="form-container">
                <h3 class="form-title">Thông tin sản phẩm</h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Tên sản phẩm</label>
                        <input type="text" id="name" name="name" required placeholder="Nhập tên sản phẩm">
                    </div>

                    <div class="form-group">
                        <label>Danh mục</label>
                        <select name="category_id" required>
                            <option value="">Chọn danh mục</option>
                            <?php
                            $cate = mysqli_query($link, "SELECT * FROM categories");
                            while($c = mysqli_fetch_assoc($cate)){
                                echo "<option value='{$c['id']}'>{$c['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Giá sản phẩm</label>
                        <input type="number" id="price" step="0.01" name="price" required placeholder="Nhập giá sản phẩm">
                    </div>

                    <div class="form-group">
                        <label for="stock_quantity">Số lượng tồn kho</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" required placeholder="Nhập số lượng">
                    </div>

                    <div class="form-group">
                        <label for="image">Hình ảnh sản phẩm</label>
                        <input type="file" id="image" name="image" accept="image/*" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="add" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Thêm sản phẩm
                        </button>
                        <a href="admin_inventory.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>