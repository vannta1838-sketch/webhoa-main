<?php
session_start();
include("connect.php");

// 1. KIỂM TRA ĐỒNG HỒ FLASH SALE
$fsDateRes = mysqli_query($link, "SELECT setting_value FROM site_settings WHERE setting_key='flash_sale_end'");
$flash_sale_end = ($rowFS = mysqli_fetch_assoc($fsDateRes)) ? $rowFS['setting_value'] : '';
$is_fs_active = (!empty($flash_sale_end) && strtotime($flash_sale_end) > time());

// 2. LẤY TẤT CẢ DANH MỤC CHO SIDEBAR
$categories = mysqli_query($link, "SELECT * FROM categories");

// 3. XỬ LÝ LỌC
$cat_id = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($link, $_GET['keyword']) : '';

// 4. TRUY VẤN SẢN PHẨM (Có JOIN bảng reviews để tính số Sao)
$sql = "SELECT p.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
        FROM products p 
        LEFT JOIN reviews r ON p.id = r.product_id 
        WHERE 1=1 ";

if ($cat_id > 0) {
    $sql .= " AND p.category_id = $cat_id ";
}
if ($keyword != '') {
    $sql .= " AND p.name LIKE '%$keyword%' ";
}

// Gom nhóm lại theo sản phẩm để tính sao
$sql .= " GROUP BY p.id ORDER BY p.id DESC";
$products = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sản Phẩm | Daisy Flower</title>
  <link rel="stylesheet" href="style.css">
  <style>
      /* --- LAYOUT CHÍNH: CHIA 2 CỘT --- */
      .shop-layout { 
          display: flex; 
          max-width: 1200px; 
          margin: 40px auto; 
          gap: 40px; 
          padding: 0 15px; 
          align-items: flex-start; 
      }
      
      /* --- CỘT TRÁI: DANH MỤC --- */
      .sidebar { 
          width: 250px; 
          flex-shrink: 0; 
      }
      .sidebar-box { 
          background: #fff0f5; /* Nền hồng nhạt y như ảnh bạn gửi */
          border-radius: 12px; 
          padding: 20px 0;
      }
      .sidebar-title { 
          color: #b10053; 
          padding: 0 20px 15px; 
          margin: 0; 
          font-size: 16px; 
          text-transform: uppercase; 
          text-align: left; 
          font-weight: bold; 
          border-bottom: 1px solid #fde2e9;
      }
      .sidebar-list { list-style: none; padding: 0; margin: 0; }
      .sidebar-list li { border-bottom: 1px solid #fde2e9; }
      .sidebar-list li:last-child { border-bottom: none; }
      .sidebar-list a { 
          display: flex; 
          justify-content: space-between; 
          align-items: center; 
          padding: 12px 20px; 
          color: #333; 
          text-decoration: none; 
          font-size: 14px; 
          font-weight: bold; 
          transition: 0.3s; 
      }
      .sidebar-list a:hover, .sidebar-list a.active { color: #d16b86; background: #ffe6eb; }
      .sidebar-list a span { font-size: 10px; color: #999; }
      
      /* --- CỘT PHẢI: KHU VỰC SẢN PHẨM --- */
      .main-content { 
          flex: 1; 
          display: flex;
          flex-direction: column;
      }
      
      /* Thanh sắp xếp góc phải */
      .sort-bar { 
          display: flex; 
          justify-content: flex-end; 
          margin-bottom: 20px; 
      }
      .sort-bar select { 
          padding: 8px 15px; border: 1px solid #ddd; border-radius: 20px; outline: none; color: #555; background: #fff; cursor: pointer; 
      }
      
      /* Lưới Sản Phẩm - ÉP CĂN GIỮA (justify-content: center) */
      .product-grid { 
          display: grid; 
          grid-template-columns: repeat(auto-fit, minmax(220px, 260px)); /* Độ rộng thẻ sản phẩm vừa phải */
          gap: 25px; 
          justify-content: center; /* Đưa toàn bộ sản phẩm vào giữa không gian còn lại */
      }
      
      /* Thẻ sản phẩm */
      .product-item { 
          margin: 0; 
          width: 100%; 
          box-sizing: border-box; 
          text-align: center;
          background: #fff;
          border-radius: 10px;
          padding: 15px;
          box-shadow: 0 2px 15px rgba(0,0,0,0.05);
          position: relative;
      }
      .product-item img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;}
      .product-item h3 { margin: 5px 0; font-size: 16px; }
      
      /* Đánh giá sao */
      .rating-stars { font-size: 13px; color: #666; margin-bottom: 10px; }
      .rating-stars span { color: #f1c40f; font-weight: bold; }
  </style>
</head>
<body>

<?php include("header.php"); ?>

<div class="shop-layout">
    
    <aside class="sidebar">
        <div class="sidebar-box">
            <h3 class="sidebar-title">DANH MỤC SẢN PHẨM</h3>
            <ul class="sidebar-list">
                <li>
                    <a href="product.php" class="<?php echo ($cat_id == 0) ? 'active' : ''; ?>">
                        Tất cả sản phẩm <span>▼</span>
                    </a>
                </li>
                <?php while($c = mysqli_fetch_assoc($categories)): ?>
                <li>
                    <a href="product.php?cat_id=<?php echo $c['id']; ?>" class="<?php echo ($cat_id == $c['id']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($c['name']); ?> <span>▼</span>
                    </a>
                </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </aside>

    <div class="main-content">
        
        <div class="sort-bar">
            <select>
                <option value="">Sắp xếp ▾</option>
                <option value="new">Mới nhất</option>
                <option value="price_asc">Giá tăng dần</option>
                <option value="price_desc">Giá giảm dần</option>
            </select>
        </div>

        <?php if ($keyword): ?>
            <p style="margin-bottom: 20px; font-size: 16px; text-align:center;">
                Kết quả tìm kiếm cho: <strong style="color: #d16b86;">"<?php echo htmlspecialchars($keyword); ?>"</strong>
            </p>
        <?php endif; ?>

        <div class="product-grid">
          <?php if($products && mysqli_num_rows($products) > 0): ?>
              <?php while($p = mysqli_fetch_assoc($products)): 
                  
                  $giaGoc = $p['price'];
                  $giaBan = $giaGoc;
                  $is_sale = false;

                  if ($is_fs_active && isset($p['flash_sale_discount']) && $p['flash_sale_discount'] > 0) {
                      $giaBan = $giaGoc - ($giaGoc * $p['flash_sale_discount'] / 100);
                      $is_sale = true;
                  }
              ?>
              <div class="product-item">
                <?php if($is_sale): ?>
                    <span class="discount" style="background: rgba(220, 53, 69, 0.85); color: #ffffff; position:absolute; top:25px; left:25px; z-index:2; border-radius:15px; padding:2px 10px; font-size:12px;">
                        -<?php echo $p['flash_sale_discount']; ?>%
                    </span>
                <?php endif; ?>
                
                <a href="product_detail.php?id=<?php echo $p['id']; ?>">
                    <img src="images/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>">
                </a>
                
                <h3>
                    <a href="product_detail.php?id=<?php echo $p['id']; ?>" style="color:#333; text-decoration:none;">
                        <?php echo $p['name']; ?>
                    </a>
                </h3>

                <div class="rating-stars">
                    <span>★ <?php echo $p['avg_rating'] ? round($p['avg_rating'], 1) : 0; ?>/5</span> 
                    (<?php echo $p['review_count']; ?>)
                </div>
                
                <p class="price" style="margin-top:0;">
                    <span style="color:#d10024; font-weight:bold; font-size:18px;"><?php echo number_format($giaBan, 0); ?>₫</span> 
                    <?php if($is_sale): ?>
                        <del style="color:#999; font-size:13px; margin-left:5px;"><?php echo number_format($giaGoc, 0); ?>₫</del>
                    <?php endif; ?>
                </p>
                
                <button class="add-to-cart-btn" data-id="<?php echo $p['id']; ?>" style="width:100%; padding:10px; border:none; background:#d16b86; color:#fff; border-radius:5px; cursor:pointer; font-weight:bold;">Thêm vào giỏ</button>
              </div>
              <?php endwhile; ?>
          <?php else: ?>
              <p style="grid-column: 1 / -1; text-align: center; color: #666; margin-top:50px;">Không có sản phẩm nào trong danh mục này.</p>
          <?php endif; ?>
        </div>
        
    </div>
</div>

<?php include("footer.php"); ?>

<script>
// Logic thêm giỏ hàng AJAX không tải lại trang
document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function() {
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
                
                setTimeout(() => {
                    this.innerText = originalText;
                    this.style.backgroundColor = "#d16b86"; 
                }, 1500);
            }
        });
    });
});
</script>

</body>
</html>