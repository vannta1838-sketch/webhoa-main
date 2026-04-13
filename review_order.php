<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) {
    die("Vui lòng đăng nhập");
}

$user_id = $_SESSION['user_id'];
$order_id = (int)$_GET['order_id'];

// check đơn hợp lệ
$order = mysqli_fetch_assoc(mysqli_query($link, "
    SELECT * FROM orders 
    WHERE id = $order_id 
    AND user_id = $user_id
    AND status = 'Đã giao'
"));

if (!$order) {
    die("Không hợp lệ");
}

// lấy sản phẩm
$items = mysqli_query($link, "
    SELECT od.*, p.name, p.image
    FROM order_details od
    JOIN products p ON od.product_id = p.id
    WHERE od.order_id = $order_id
");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đánh giá đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("header.php"); ?>

<div class="container" style="max-width:1000px;margin:30px auto;">
    <h2 style="text-align:center;color:#d16b86;">Đánh giá đơn hàng #<?php echo $order_id; ?></h2>

    <?php while($item = mysqli_fetch_assoc($items)) { ?>

        <div style="background:#fff;padding:20px;margin:20px 0;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);display:flex;gap:20px;align-items:center;">
            
            <img src="images/<?php echo $item['image']; ?>" 
                 style="width:120px;height:120px;object-fit:cover;border-radius:10px;">

            <div style="flex:1;">
                <h3><?php echo $item['name']; ?></h3>

                <?php
                $check = mysqli_query($link, "
                    SELECT * FROM reviews 
                    WHERE user_id = $user_id 
                    AND product_id = {$item['product_id']}
                    AND order_id = $order_id
                ");
                ?>

                <?php if (mysqli_num_rows($check) > 0) { ?>
                    <p style="color:green;">✔ Bạn đã đánh giá</p>
                <?php } else { ?>

                    <form action="submit_review.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

                        <select name="rating" style="padding:6px;">
                            <option value="5">⭐⭐⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="1">⭐</option>
                        </select>

                        <br><br>

                        <textarea name="comment" 
                                  placeholder="Nhận xét..."
                                  style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;"></textarea>

                        <br><br>

                        <button type="submit" 
                                style="background:#d16b86;color:#fff;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;">
                            Gửi đánh giá
                        </button>
                    </form>

                <?php } ?>
            </div>

        </div>

    <?php } ?>
</div>

<?php include("footer.php"); ?>

</body>
</html>