<?php
session_start();
include("connect.php");

// 1. KIỂM TRA QUYỀN ADMIN (Bảo mật)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
}

$msg = '';

// 2. XỬ LÝ XÓA KHÁCH HÀNG
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    
    // Giữ lại lịch sử đơn hàng (set user_id = NULL)
    mysqli_query($link, "UPDATE orders SET user_id = NULL WHERE user_id = $del_id");
    
    // Xóa đánh giá (nếu có bảng reviews)
    $check_reviews = mysqli_query($link, "SHOW TABLES LIKE 'reviews'");
    if(mysqli_num_rows($check_reviews) > 0) {
        mysqli_query($link, "DELETE FROM reviews WHERE user_id = $del_id");
    }

    // Xóa tài khoản khách hàng
    mysqli_query($link, "DELETE FROM users WHERE id = $del_id");
    
    header("Location: admin_customers.php?deleted=1");
    exit();
}

if(isset($_GET['deleted'])) {
    $msg = "<div class='success-msg'>🗑️ Đã xóa tài khoản khách hàng thành công!</div>";
}

// 3. LẤY DANH SÁCH KHÁCH HÀNG
$users_query = mysqli_query($link, "SELECT * FROM users WHERE role != 'admin' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Khách Hàng | Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; padding: 20px;}
        .admin-container { max-width: 1100px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .success-msg { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; text-align: center;}
        
        .admin-nav { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #eee; display: flex; gap: 10px; }
        .admin-nav a { text-decoration: none; color: #555; font-weight: bold; padding: 8px 15px; border-radius: 5px; background: #f8f9fa; border: 1px solid #ddd; transition: 0.3s; }
        .admin-nav a:hover, .admin-nav a.active { background: #d16b86; color: #fff; border-color: #d16b86; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 12px; border: 1px solid #eee; text-align: left; vertical-align: middle;}
        th { background: #333; color: white; text-transform: uppercase; font-size: 13px;}
        tr:hover { background-color: #fffafb; }
        
        .btn-delete { background: #ff4d4d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 20px; font-size: 12px; font-weight: bold; transition: 0.3s;}
        .btn-delete:hover { background: #cc0000; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        
        .badge-order { background: #eef7ff; color: #005baa; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 13px; }
        .badge-money { color: #27ae60; font-weight: bold; font-size: 16px; }
        .user-avatar { width: 45px; height: 45px; background: #d16b86; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px; text-transform: uppercase; }
        
        /* Style cho link nhấn vào tên */
        .customer-link { text-decoration: none; color: inherit; display: flex; align-items: center; gap: 15px; }
        .customer-link:hover .customer-name { color: #d16b86; text-decoration: underline; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2 style="color: #333; margin-bottom: 25px;">👥 Quản Lý Khách Hàng</h2>
    
    <div class="admin-nav">
        <a href="admin_products.php">🛍️ Sản phẩm</a>
        <a href="admin_orders.php">📦 Đơn hàng</a>
        <a href="admin_customers.php" class="active">👥 Khách hàng</a>
    </div>

    <?php echo $msg; ?>

    <table>
        <thead>
            <tr>
                <th width="50">ID</th>
                <th>Khách hàng (Nhấn để xem đơn)</th>
                <th>Liên hệ</th>
                <th style="text-align: center;">Số đơn</th>
                <th style="text-align: right;">Tổng chi tiêu</th>
                <th style="text-align: center;">Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if($users_query && mysqli_num_rows($users_query) > 0): ?>
            <?php while($u = mysqli_fetch_assoc($users_query)): 
                $uid = $u['id'];
                
                // Thống kê đơn hàng (Chỉ tính đơn không bị hủy)
                $stat_res = mysqli_query($link, "SELECT COUNT(id) as total_orders, SUM(total) as total_spent FROM orders WHERE user_id = $uid AND status != 'Đã hủy'");
                $stat = mysqli_fetch_assoc($stat_res);
                $total_orders = $stat['total_orders'] ?? 0;
                $total_spent = $stat['total_spent'] ?? 0;
                
                $first_letter = mb_substr($u['username'], 0, 1, 'UTF-8');
            ?>
            <tr>
                <td>#<?php echo $u['id']; ?></td>
                <td>
                    <a href="admin_customer_orders.php?uid=<?php echo $u['id']; ?>" class="customer-link">
                        <div class="user-avatar"><?php echo $first_letter; ?></div>
                        <div>
                            <strong class="customer-name" style="font-size: 15px;"><?php echo htmlspecialchars($u['username']); ?></strong>
                            <div style="font-size: 11px; color: #aaa;">Xem lịch sử mua hàng &rarr;</div>
                        </div>
                    </a>
                </td>
                <td>
                    <div style="font-size: 13px;">
                        📧 <?php echo !empty($u['email']) ? htmlspecialchars($u['email']) : '<i>Chưa có</i>'; ?><br>
                        📞 <?php echo !empty($u['phone']) ? htmlspecialchars($u['phone']) : '<i>Chưa có</i>'; ?>
                    </div>
                </td>
                <td style="text-align: center;">
                    <span class="badge-order"><?php echo $total_orders; ?> đơn</span>
                </td>
                <td style="text-align: right;">
                    <span class="badge-money"><?php echo number_format($total_spent, 0); ?>₫</span>
                </td>
                <td style="text-align: center;">
                    <a href="admin_customers.php?delete=<?php echo $u['id']; ?>" class="btn-delete" onclick="return confirm('Xóa khách hàng [ <?php echo htmlspecialchars($u['username']); ?> ]?\n\nLưu ý: Đơn hàng cũ vẫn được giữ lại trong báo cáo.');">🗑️ Xóa</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center; padding: 50px; color:#999;">Chưa có thành viên nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>