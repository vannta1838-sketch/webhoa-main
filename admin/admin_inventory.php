<?php
require_once '../connect.php';
require_once 'admin_check.php';

$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = mysqli_prepare($link, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_inventory.php");
    exit;
}

$products = mysqli_query($link, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm - Daisy Flower</title>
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
        
        /* Table */
        .table-container { background: var(--white); padding: 25px; border-radius: var(--radius); box-shadow: var(--shadow); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 14px; border-bottom: 1px solid #eee; text-align: center; font-size: 15px; }
        th:nth-child(2), td:nth-child(2) { text-align: left; }
        th { background: var(--primary-light); color: var(--text); font-weight: 600; }
        td img { width: 75px; border-radius: 6px; }
        
        .btn-edit {
            padding: 6px 12px; background: #FF9800; color: var(--white); border: none;
            border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s;
            margin-right: 5px; display: inline-block;
        }
        .btn-edit:hover { background: #F57C00; }
        
        .btn-update {
            padding: 6px 12px; background: var(--primary); color: var(--white); border: none;
            border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s;
            margin-right: 5px; display: inline-block;
        }
        .btn-update:hover { background: #c2185b; }
        
        .btn-delete {
            padding: 6px 12px; background: #dc3545; color: var(--white); border: none;
            border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s;
            display: inline-block;
        }
        .btn-delete:hover { background: #c82333; }
        
        .action-buttons { display: flex; gap: 5px; justify-content: center; align-items: center; }
        
        /* Action bar */
        .action-bar { 
            margin-bottom: 20px; display: flex; justify-content: flex-end; 
        }
        
        .btn-add-product {
            padding: 6px 12px; background: #2E7D32; color: var(--white); border: none;
            border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-add-product:hover { 
            background: #1B5E20;
        }
        .btn-add-product i { font-size: 14px; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; }
            .header { flex-direction: column; gap: 15px; }
            .action-bar { justify-content: center; margin-bottom: 25px; }
            .btn-add-product { width: auto; justify-content: center; }
            table { font-size: 12px; }
            th, td { padding: 8px; }
            .action-buttons { flex-direction: column; gap: 3px; }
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
                <h2>📦 Danh sách sản phẩm trong kho</h2>
                <div class="user-info">
                    <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                    <a href="admin_logout.php" class="logout">
                        <img src="../images/logout.png" alt="Đăng xuất" />
                    </a>
                </div>
            </div>
            
            <!-- Nút thêm sản phẩm -->
            <div class="action-bar">
                <a href="admin_addproduct.php" class="btn-add-product">
                    <i class="fas fa-plus-circle"></i> Thêm sản phẩm mới
                </a>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td><img src="../images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= number_format($row['price']) ?>đ</td>
                                <td><?= $row['stock_quantity'] ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn-edit" href="admin_editproduct.php?id=<?= $row['id'] ?>">
                                            <i class="fas fa-pen"></i> Sửa
                                        </a>
                                        <a class="btn-update" href="admin_updatestock.php?id=<?= $row['id'] ?>">
                                            <i class="fas fa-edit"></i> Cập nhật
                                        </a>
                                        <a class="btn-delete" href="admin_inventory.php?delete=<?= $row['id'] ?>" 
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Xác nhận xóa sản phẩm
        function confirmDelete(productName) {
            return confirm(`Bạn có chắc chắn muốn xóa sản phẩm "${productName}"?`);
        }
    </script>
</body>
</html>