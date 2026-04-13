<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];

// 1. LẤY TRẠNG THÁI TỪ URL (Mặc định để trống để hiện TOÀN BỘ đơn hàng)
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// 2. TRUY VẤN SQL THÔNG MINH
$sql = "SELECT * FROM orders WHERE user_id = $user_id";
if ($status_filter != '') {
    $sql .= " AND status = '$status_filter'";
}
$sql .= " ORDER BY id DESC";

$orders = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng | Daisy Flower</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 1100px; margin: 30px auto; padding: 0 15px; }
        
        /* CSS cho hệ thống Tab điều hướng */
        .order-tabs { display: flex; background: #fff; margin-bottom: 25px; border-bottom: 2px solid #eee; overflow-x: auto; }
        .tab-item { flex: 1; text-align: center; padding: 15px 10px; text-decoration: none; color: #555; font-weight: bold; font-size: 14px; border-bottom: 3px solid transparent; transition: 0.3s; white-space: nowrap; }
        .tab-item.active { color: #d16b86; border-bottom-color: #d16b86; background: #fffcfd; }
        .tab-item:hover { color: #d16b86; }
        
        .order-card { 
            background: #fff; 
            border-radius: 8px; 
            padding: 25px; 
            margin-bottom: 20px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
            border: 1px solid #eee;
            text-align: left;
            line-height: 1.6;
        }
        .order-header-title { color: #b10053; font-weight: bold; font-size: 18px; margin-bottom: 15px; border-bottom: 1px solid #f9f9f9; padding-bottom: 10px; }
        .info-row { margin-bottom: 5px; font-size: 15px; }
        .info-label { font-weight: bold; display: inline-block; width: 120px; }
        
        /* Màu sắc trạng thái cho khách dễ nhìn */
        .status-badge { font-weight: bold; color: #d16b86; }

        .product-list { margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ddd; color: #555; font-size: 14px; }
    </style>
</head>
<body>

<?php include("header.php"); ?>

<div class="container">
    <h2 style="text-align: center; color: #b10053; text-transform: uppercase; margin-bottom: 30px;">Quản lý đơn hàng</h2>
    
    <div class="order-tabs">
        <a href="quanlydonhang.php" class="tab-item <?php echo ($status_filter == '') ? 'active' : ''; ?>">Tất cả</a>
        <?php 
        $list_st = ['Chờ xác nhận', 'Chờ lấy hàng', 'Đang giao hàng', 'Hoàn thành', 'Đã hủy'];
        foreach($list_st as $st): 
        ?>
            <a href="?status=<?php echo urlencode($st); ?>" class="tab-item <?php echo ($status_filter == $st) ? 'active' : ''; ?>">
                <?php echo $st; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if(mysqli_num_rows($orders) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($orders)): ?>
            
            <div class="order-card">
                <div class="order-header-title">Mã đơn: #<?php echo $row['id']; ?> | Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></div>
                
                <div class="info-row"><span class="info-label">Người nhận:</span> <?php echo htmlspecialchars($row['fullname']); ?></div>
                <div class="info-row"><span class="info-label">Điện thoại:</span> <?php echo htmlspecialchars($row['phone']); ?></div>
                <div class="info-row"><span class="info-label">Địa chỉ:</span> <?php echo htmlspecialchars($row['address']); ?></div>
                <div class="info-row">
                    <span class="info-label">Trạng thái:</span> 
                    <span class="status-badge"><?php echo $row['status']; ?></span>
                </div>
                <div class="info-row"><span class="info-label">Tổng tiền:</span> <span style="color: #28a745; font-weight:bold;"><?php echo number_format($row['total'], 0); ?>₫</span></div>

                <div class="product-list">
                    <?php
                    $oid = $row['id'];
                    $details = mysqli_query($link, "SELECT od.*, p.name FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = $oid");
                    while($d = mysqli_fetch_assoc($details)) {
                        echo "- " . htmlspecialchars($d['name']) . " | SL: " . $d['quantity'] . " | Giá: " . number_format($d['price'], 0) . "₫<br>";
                    }
                    ?>
                </div>
                
                <div style="text-align: right; margin-top: 15px;">
                    <a href="order_detail_view.php?id=<?php echo $row['id']; ?>" style="display: inline-block; padding: 8px 20px; border: 1px solid #d16b86; border-radius: 5px; color: #d16b86; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s;">
                        Xem chi tiết đơn hàng &rarr;
                    </a>
                </div>
            </div>

        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 0; color: #999; background: #fff; border-radius: 8px;">
            <img src="images/empty-cart.png" alt="" style="width: 80px; opacity: 0.3; margin-bottom: 15px;"><br>
            Bạn chưa có đơn hàng nào ở mục này.
        </div>
    <?php endif; ?>

</div>

<?php include("footer.php"); ?>
</body>
</html>