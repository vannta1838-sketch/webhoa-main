<?php
session_start();
include("connect.php");

// 1. Tự động Setup DB (Tạo bảng cài đặt và thêm cột discount vào bảng products)
mysqli_query($link, "CREATE TABLE IF NOT EXISTS site_settings (setting_key VARCHAR(50) PRIMARY KEY, setting_value VARCHAR(255))");
$checkCol = mysqli_query($link, "SHOW COLUMNS FROM products LIKE 'flash_sale_discount'");
if (mysqli_num_rows($checkCol) == 0) {
    mysqli_query($link, "ALTER TABLE products ADD COLUMN flash_sale_discount INT DEFAULT 0");
}

// 2. Xử lý khi Admin bấm nút Lưu
$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_flashsale'])) {
    $end_time = $_POST['end_time'];
    
    // Lưu thời gian kết thúc
    $checkDate = mysqli_query($link, "SELECT * FROM site_settings WHERE setting_key='flash_sale_end'");
    if(mysqli_num_rows($checkDate) > 0) {
        mysqli_query($link, "UPDATE site_settings SET setting_value='$end_time' WHERE setting_key='flash_sale_end'");
    } else {
        mysqli_query($link, "INSERT INTO site_settings (setting_key, setting_value) VALUES ('flash_sale_end', '$end_time')");
    }

    // Reset toàn bộ % giảm giá về 0 (Xóa flash sale cũ)
    mysqli_query($link, "UPDATE products SET flash_sale_discount = 0");

    // Cập nhật % giảm giá cho các sản phẩm được tích chọn
    if (!empty($_POST['selected_products'])) {
        foreach ($_POST['selected_products'] as $pid) {
            $discount = (int)$_POST['discount_'.$pid];
            if ($discount > 0) {
                mysqli_query($link, "UPDATE products SET flash_sale_discount=$discount WHERE id=$pid");
            }
        }
    }
    $msg = "Cập nhật Flash Sale thành công!";
}

// 3. Lấy dữ liệu hiện tại để hiển thị lên Form
$resDate = mysqli_query($link, "SELECT setting_value FROM site_settings WHERE setting_key='flash_sale_end'");
$current_end_time = ($row = mysqli_fetch_assoc($resDate)) ? $row['setting_value'] : date('Y-m-d\TH:i');

$products = mysqli_query($link, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Flash Sale | Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; }
        .admin-container { max-width: 900px; margin: 40px auto; padding: 25px; background: #fff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 25px; }
        .form-group label { font-weight: bold; display: block; margin-bottom: 10px; font-size: 16px;}
        input[type="datetime-local"] { padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 15px;}
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; vertical-align: middle;}
        th { background: #f8f9fa; }
        .discount-input { width: 70px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; text-align: center;}
        .success-msg { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;}
        .btn-save { background: #d16b86; color: #fff; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s;}
        .btn-save:hover { background: #b10053; }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>
<div class="admin-container">
    <h2>⚡ Cài Đặt Chương Trình Flash Sale</h2>
    <?php if($msg) echo "<div class='success-msg'>$msg</div>"; ?>

    <form method="POST">
        <div class="form-group">
            <label>1. Thời gian kết thúc (Đồng hồ đếm ngược sẽ chạy đến giờ này):</label>
            <input type="text" id="datetime-picker" name="end_time" value="<?php echo date('Y-m-d H:i', strtotime($current_end_time)); ?>" required style="padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 15px; width: 250px;">
        </div>

        <div class="form-group">
            <label>2. Chọn sản phẩm tham gia (Tích vào ô đầu tiên và nhập % giảm):</label>
            <table>
                <tr>
                    <th style="text-align:center;">Tham gia</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá gốc</th>
                    <th>% Giảm giá</th>
                </tr>
                <?php while($p = mysqli_fetch_assoc($products)): 
                    $is_checked = $p['flash_sale_discount'] > 0 ? 'checked' : '';
                    $discount_val = $p['flash_sale_discount'] > 0 ? $p['flash_sale_discount'] : 0;
                ?>
                <tr>
                    <td style="text-align:center;">
                        <input type="checkbox" name="selected_products[]" value="<?php echo $p['id']; ?>" <?php echo $is_checked; ?> style="width:18px; height:18px;">
                    </td>
                    <td><img src="images/<?php echo $p['image']; ?>" width="60" style="border-radius:5px;"></td>
                    <td><?php echo $p['name']; ?></td>
                    <td><?php echo number_format($p['price'], 0); ?>₫</td>
                    <td>
                        <input type="number" name="discount_<?php echo $p['id']; ?>" class="discount-input" value="<?php echo $discount_val; ?>" min="0" max="100"> %
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <button type="submit" name="update_flashsale" class="btn-save">💾 Lưu Chương Trình Flash Sale</button>
    </form>
</div>
<script>
    flatpickr("#datetime-picker", {
        enableTime: true,
        dateFormat: "Y-m-d H:i", // Định dạng chuẩn để lưu vào CSDL
        altInput: true,
        altFormat: "d/m/Y h:i K", // Định dạng hiển thị ra ngoài (có AM/PM)
        time_24hr: false // Sử dụng hệ 12 giờ
    });
</script>
</body>
</html>