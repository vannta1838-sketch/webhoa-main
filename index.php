<?php
// Gọi file kết nối CSDL để sử dụng biến $link
include("connect.php"); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Daisy Flower</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* CSS Gọn cho Flash Sale */
        .flash-sale { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%); padding: 40px 20px; text-align: center; margin: 30px 0; border-radius: 10px; }
        .flash-sale-header { display: flex; justify-content: center; align-items: center; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;}
        .flash-sale-header h2 { color: #d10024; font-size: 32px; margin: 0; text-transform: uppercase; display: flex; align-items: center; gap: 10px;}
        .countdown { display: flex; gap: 10px; }
        .time-box { background: #333; color: #fff; padding: 10px 15px; border-radius: 5px; font-weight: bold; font-size: 20px;}
        .time-box span { font-size: 12px; display: block; font-weight: normal;}
        
        /* Cải tiến nhỏ cho nút thêm giỏ hàng */
        .add-to-cart-btn { cursor: pointer; transition: 0.3s; border: none; padding: 10px 20px; border-radius: 5px; background: #333; color: #fff;}
        .add-to-cart-btn:hover { background-color: #d16b86; color: white; }

        /* Style để link sản phẩm không bị đổi màu và gạch chân */
        .product-item a { text-decoration: none; color: inherit; display: block; }
        .product-item h3:hover { color: #d16b86; }
        .product-item img { transition: 0.3s; }
        .product-item img:hover { transform: scale(1.03); }
    </style>
</head>
<body>

<?php include("header.php"); ?>

    <section class="hero">
    <div class="hero-content">
        <h2>Fresh Flowers</h2>
        <h3>Gửi trao yêu thương qua từng sắc hoa</h3>
        <p>Mỗi bó hoa là một thông điệp nhỏ – nhẹ nhàng, tinh tế, và đầy cảm xúc.</p>
        <a href="product.php" class="btn">Mua Ngay</a>
    </div>
    </section>
    
    <section class="services">
    <div class="service-box"><img src="images/truck.png" alt="Giao Hoa" /><h3>Giao Hoa Hỏa Tốc</h3></div>
    <div class="service-box"><img src="images/photo.png" alt="Chụp Hình" /><h3>Chụp Hình Trước & Sau Khi Giao</h3></div>
    <div class="service-box"><img src="images/guarantee.png" alt="Cam Kết" /><h3>Cam Kết & Chất Lượng</h3></div>
    </section>

    <?php
    $fsDateRes = mysqli_query($link, "SELECT setting_value FROM site_settings WHERE setting_key='flash_sale_end'");
    $flash_sale_end = ($row = mysqli_fetch_assoc($fsDateRes)) ? $row['setting_value'] : date('Y-m-d\TH:i:s', strtotime('+1 days'));
    $fsProducts = mysqli_query($link, "SELECT * FROM products WHERE flash_sale_discount > 0");
    ?>

    <?php if($fsProducts && mysqli_num_rows($fsProducts) > 0): ?>
    <section class="flash-sale">
        <div class="flash-sale-header">
            <h2>⚡ FLASH SALE CHỚP NHOÁNG ⚡</h2>
            <div class="countdown" id="countdown">
                <div class="time-box" id="days">00<span>Ngày</span></div>
                <div class="time-box" id="hours">00<span>Giờ</span></div>
                <div class="time-box" id="minutes">00<span>Phút</span></div>
                <div class="time-box" id="seconds">00<span>Giây</span></div>
            </div>
        </div>
        <div class="product-list">
            
            <?php while($fp = mysqli_fetch_assoc($fsProducts)): 
                $giamGia = $fp['flash_sale_discount'];
                $giaGoc = $fp['price'];
                $giaMoi = $giaGoc - ($giaGoc * $giamGia / 100);
            ?>
            <div class="product-item">
              <span class="discount" style="background: rgba(220, 53, 69, 0.85); color: #ffffff;">-<?php echo $giamGia; ?>%</span>
              <a href="product_detail.php?id=<?php echo $fp['id']; ?>">
                <img src="images/<?php echo $fp['image']; ?>" alt="<?php echo $fp['name']; ?>">
              </a>
              <a href="product_detail.php?id=<?php echo $fp['id']; ?>">
                <h3><?php echo $fp['name']; ?></h3>
              </a>
              <p class="price"><?php echo number_format($giaMoi, 0); ?>₫ <del><?php echo number_format($giaGoc, 0); ?>₫</del></p>
              <button class="add-to-cart-btn" data-id="<?php echo $fp['id']; ?>">Thêm vào giỏ</button>
            </div>
            <?php endwhile; ?>

        </div>
    </section>
    <?php endif; ?>

    <?php
    $normalProducts = mysqli_query($link, "SELECT * FROM products WHERE flash_sale_discount = 0 OR flash_sale_discount IS NULL ORDER BY id DESC LIMIT 8");
    ?>
    
    <section class="products-section">
      <h2>Sản phẩm mới</h2>
      <div class="product-list">
        
        <?php if($normalProducts && mysqli_num_rows($normalProducts) > 0): ?>
            <?php while($np = mysqli_fetch_assoc($normalProducts)): ?>
            <div class="product-item">
              <a href="product_detail.php?id=<?php echo $np['id']; ?>">
                <img src="images/<?php echo $np['image']; ?>" alt="<?php echo $np['name']; ?>">
              </a>
              <a href="product_detail.php?id=<?php echo $np['id']; ?>">
                <h3><?php echo $np['name']; ?></h3>
              </a>
              <p class="price"><?php echo number_format($np['price'], 0); ?>₫</p>
              <button class="add-to-cart-btn" data-id="<?php echo $np['id']; ?>">Thêm vào giỏ</button>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="width: 100%; text-align: center;">Chưa có sản phẩm mới nào.</p>
        <?php endif; ?>

      </div>
    </section>

<?php include("footer.php"); ?>

<script>
// Giữ nguyên toàn bộ logic Script đếm ngược và AJAX cũ của bạn
const countDownDate = new Date("<?php echo date('Y-m-d\TH:i:s', strtotime($flash_sale_end)); ?>").getTime();
const x = setInterval(function() {
  const now = new Date().getTime();
  const distance = countDownDate - now;
  if (distance < 0) {
    clearInterval(x);
    let cdDiv = document.getElementById("countdown");
    if(cdDiv) cdDiv.innerHTML = "<div style='font-size:24px; font-weight:bold; color:#d10024;'>ĐÃ KẾT THÚC</div>";
    return;
  }
  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);
  let elDays = document.getElementById("days");
  if(elDays) {
      elDays.innerHTML = (days < 10 ? '0'+days : days) + "<span>Ngày</span>";
      document.getElementById("hours").innerHTML = (hours < 10 ? '0'+hours : hours) + "<span>Giờ</span>";
      document.getElementById("minutes").innerHTML = (minutes < 10 ? '0'+minutes : minutes) + "<span>Phút</span>";
      document.getElementById("seconds").innerHTML = (seconds < 10 ? '0'+seconds : seconds) + "<span>Giây</span>";
  }
}, 1000);

document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        // Ngăn chặn việc bấm nút nhảy vào trang chi tiết (do nút nằm trong thẻ a nếu có lỡ tay bao bọc)
        e.preventDefault(); 
        let productId = this.getAttribute('data-id');
        let formData = new FormData();
        formData.append('id', productId);
        fetch('add_to_cart_ajax.php', { method: 'POST', body: formData })
        .then(response => response.text())
        .then(data => {
            let cartCountEl = document.getElementById('cart-count');
            if(cartCountEl) {
                cartCountEl.innerText = data;
                let originalText = this.innerText;
                this.innerText = "✓ Đã thêm";
                this.style.backgroundColor = "#27ae60";
                this.style.color = "white";
                setTimeout(() => {
                    this.innerText = originalText;
                    this.style.backgroundColor = "";
                    this.style.color = "";
                }, 1500);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
</body>
</html>