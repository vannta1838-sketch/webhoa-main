<?php
session_start();
include("connect.php");
include("header.php");

// 1. LẤY ID SẢN PHẨM TỪ URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. TRUY VẤN THÔNG TIN SẢN PHẨM
$product_query = mysqli_query($link, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($product_query);

if (!$product) {
    header("Location: index.php");
    exit();
}

// 3. KIỂM TRA ĐỒNG HỒ FLASH SALE
$fsDateRes = mysqli_query($link, "SELECT setting_value FROM site_settings WHERE setting_key='flash_sale_end'");
$flash_sale_end = ($rowFS = mysqli_fetch_assoc($fsDateRes)) ? $rowFS['setting_value'] : '';
$is_fs_active = (!empty($flash_sale_end) && strtotime($flash_sale_end) > time());

// 4. TÍNH TOÁN GIÁ BÁN HIỆN TẠI
$giaGoc = $product['price'];
$giaBan = $giaGoc;
$is_sale = false;

if ($is_fs_active && isset($product['flash_sale_discount']) && $product['flash_sale_discount'] > 0) {
    $giaBan = $giaGoc - ($giaGoc * $product['flash_sale_discount'] / 100);
    $is_sale = true;
}

// 5. LẤY DỮ LIỆU ĐÁNH GIÁ (SAO)
$avg = mysqli_fetch_assoc(mysqli_query($link, "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE product_id = $id"));

// 6. LẤY DỮ LIỆU ĐÃ BÁN
$sold = mysqli_fetch_assoc(mysqli_query($link, "SELECT SUM(quantity) as total_sold FROM order_details WHERE product_id = $id"));

// 7. DANH SÁCH BÌNH LUẬN
$reviews = mysqli_query($link, "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $id ORDER BY r.created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?> | Daisy Flower</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.min.js"></script>
    <style>
        .container { max-width: 1200px; margin: 40px auto; }
        .product-detail {
            display: flex;
            align-items: stretch;
            gap: 40px;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .product-img { flex: 1; position: relative; min-height: 400px; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; display: block; }
        .flash-sale-badge {
            position: absolute; top: 20px; left: 20px; background-color: #de5363;
            color: white; padding: 6px 18px; border-radius: 25px; font-weight: bold; z-index: 10;
        }
        .product-info { flex: 1.2; display: flex; flex-direction: column; justify-content: center; }
        .product-info h2 { font-size: 32px; color: #333; margin-top: 0; }
        .rating-row { color: #666; font-size: 15px; margin: 10px 0 20px; }
        .stars { color: #f1c40f; font-weight: bold; }
        .price-row { margin-bottom: 25px; display: flex; align-items: baseline; gap: 15px; }
        .current-price { font-size: 30px; color: #d10024; font-weight: bold; }
        .old-price { font-size: 18px; color: #999; text-decoration: line-through; }
        .divider { border: none; border-top: 1px dashed #eee; margin-bottom: 20px; }
        .desc-title { font-weight: bold; display: block; margin-bottom: 10px; color: #333; }
        .desc-text { color: #555; line-height: 1.6; margin-bottom: 30px; }
        .action-buttons { display: flex; gap: 15px; }
        .btn { flex: 1; padding: 15px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; text-align: center; transition: 0.3s; }
        .btn-cart { background: #fff; color: #d96b7b; border: 1px solid #d96b7b; }
        .btn-cart:hover { background: #fff0f2; }
        .btn-buy { background: #d96b7b; color: white; border: none; text-decoration: none; }
        .btn-buy:hover { background: #c75a6a; }

        /* Khu vực đánh giá */
        .review-box { margin-top: 30px; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .review-box h3 { margin-top: 0; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .review-item { padding: 15px 0; border-bottom: 1px solid #f9f9f9; }
        
        /* Style cho Form đánh giá */
        .review-form { background: #fdf2f5; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f2cbd3; }
        .review-form textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; margin: 10px 0; font-family: inherit; box-sizing: border-box; }
        .btn-submit-review { background: #d16b86; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="product-detail">
        <div class="product-img">
            <?php if($is_sale): ?>
                <div class="flash-sale-badge">⚡ Đang Giảm -<?php echo $product['flash_sale_discount']; ?>%</div>
            <?php endif; ?>
            <img src="images/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="product-info">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            
            <div class="rating-row">
                <span class="stars">★ <?php echo $avg['avg_rating'] ? round($avg['avg_rating'],1) : 0; ?>/5</span>
                <span>(<?php echo $avg['total']; ?> đánh giá) | Đã bán: <?php echo $sold['total_sold'] ? $sold['total_sold'] : 0; ?></span>
            </div>

            <div class="price-row">
                <span class="current-price"><?php echo number_format($giaBan, 0); ?>₫</span>
                <?php if($is_sale): ?>
                    <span class="old-price"><?php echo number_format($giaGoc, 0); ?>₫</span>
                <?php endif; ?>
            </div>

            <hr class="divider">

            <span class="desc-title">Mô tả</span>
            <div class="desc-text">
                <?php echo !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : "Hoa tươi thiết kế tinh tế, giao nhanh trong ngày."; ?>
            </div>

            <div class="action-buttons">
                <button class="btn btn-cart" id="addCart">🛒 Thêm vào giỏ hàng</button>
                <a href="buy_now.php?id=<?php echo $product['id']; ?>" class="btn btn-buy">Mua ngay</a>
            </div>
        </div>
    </div>

    <div class="review-box">
        <h3>Đánh giá sản phẩm</h3>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="review-form">
                <h4 style="margin-top:0; color:#b10053;">Để lại đánh giá của bạn</h4>
                <form action="process_review.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                    
                    <label>Chọn số sao:</label>
                    <select name="rating" required style="padding: 5px; border-radius: 4px;">
                        <option value="5">5 Sao (Rất tốt)</option>
                        <option value="4">4 Sao</option>
                        <option value="3">3 Sao</option>
                        <option value="2">2 Sao</option>
                        <option value="1">1 Sao</option>
                    </select>

                    <textarea name="comment" rows="3" placeholder="Bó hoa này thế nào? Chia sẻ cảm nhận của bạn nhé..." required></textarea>
                    
                    <button type="submit" class="btn-submit-review">Gửi đánh giá ngay</button>
                </form>
            </div>
        <?php else: ?>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #eee; margin-bottom: 30px; text-align: center; color: #666;">
                Vui lòng <a href="login.php" style="color:#d16b86; font-weight:bold; text-decoration:none;">đăng nhập</a> để viết đánh giá cho sản phẩm này.
            </div>
        <?php endif; ?>

        <?php if(mysqli_num_rows($reviews) > 0): ?>
            <?php while($r = mysqli_fetch_assoc($reviews)): ?>
                <div class="review-item">
                    <b style="font-size: 16px; color: #333;"><?php echo htmlspecialchars($r['username']); ?></b>
                    <div class="stars" style="margin: 5px 0;">
                        <?php echo str_repeat('★', $r['rating']); echo str_repeat('☆', 5 - $r['rating']); ?>
                        <small style="color:#999; font-weight:normal; margin-left:10px;">(<?php echo date('d/m/Y', strtotime($r['created_at'])); ?>)</small>
                    </div>
                    <p style="color: #555; margin: 8px 0;"><?php echo nl2br(htmlspecialchars($r['comment'])); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: #888; text-align: center; padding: 20px;">Chưa có đánh giá nào cho sản phẩm này.</p>
        <?php endif; ?>
    </div>
</div>

<script>
// XỬ LÝ THÊM VÀO GIỎ BẰNG AJAX
$("#addCart").click(function(){
    var btn = $(this);
    $.post("add_to_cart_ajax.php", { id: <?php echo $product['id']; ?> }, function(res){
        $("#cart-count").text(res);
        var originalText = btn.html();
        btn.html("✓ Đã thêm").css({"background-color":"#27ae60", "color":"#fff", "border-color":"#27ae60"});
        setTimeout(function(){
            btn.html(originalText).css({"background-color":"", "color":"", "border-color":""});
        }, 1500);
    });
});
</script>

<?php include("footer.php"); ?>
</body>
</html>