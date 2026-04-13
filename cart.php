<?php
session_start();
include("connect.php");

// 1. KIỂM TRA THỜI GIAN FLASH SALE CHUNG
$fsDateRes = mysqli_query($link, "SELECT setting_value FROM site_settings WHERE setting_key='flash_sale_end'");
$flash_sale_end = '';
if ($row = mysqli_fetch_assoc($fsDateRes)) {
    $flash_sale_end = $row['setting_value'];
}
$is_flash_sale_active = false;
if (!empty($flash_sale_end) && strtotime($flash_sale_end) > time()) {
    $is_flash_sale_active = true;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Giỏ hàng | Daisy Flower</title>
  <link rel="stylesheet" href="style.css">
  <style>
      .old-price { text-decoration: line-through; color: #999; font-size: 0.85em; display: block; }
      .sale-badge { background: #d10024; color: white; padding: 2px 6px; border-radius: 4px; font-size: 12px; font-weight: bold; margin-left: 5px; }
  </style>
</head>
<body>

<?php include("header.php"); ?>

<div class="cart-container">
  <h2 class="about-title"><span>Giỏ Hàng</span></h2>  
  
  <?php
  if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
      echo '<p class="empty-cart">Giỏ hàng của bạn đang trống.</p>';
  } else {
      echo '<form action="checkout.php" method="POST" id="cartForm">';
      echo '<table>';
      echo '<tr>
              <th><input type="checkbox" id="checkAll" checked></th>
              <th>Ảnh</th><th>Tên hoa</th><th>Giá bán</th><th>Số lượng</th><th>Thành tiền</th><th>Xóa</th>
            </tr>';

      $total = 0;

      foreach ($_SESSION['cart'] as $id => $qty) {
          $sql = "SELECT * FROM products WHERE id=$id";
          $result = mysqli_query($link, $sql);

          if ($row = mysqli_fetch_assoc($result)) {
              
              // --- XỬ LÝ TÍNH GIÁ FLASH SALE ---
              $giaBan = $row['price']; // Mặc định là giá gốc
              $giaGoc = $row['price'];
              $is_sale_item = false;

              // Nếu Flash Sale đang diễn ra VÀ sản phẩm này có % giảm giá > 0
              if ($is_flash_sale_active && isset($row['flash_sale_discount']) && $row['flash_sale_discount'] > 0) {
                  $giamGia = $row['flash_sale_discount'];
                  $giaBan = $giaGoc - ($giaGoc * $giamGia / 100);
                  $is_sale_item = true;
              }
              // ---------------------------------

              $subtotal = $giaBan * $qty;
              $total += $subtotal;

              echo '<tr>';
              echo '<td><input type="checkbox" name="selected_items[]" value="'.$id.'" class="item-check" data-subtotal="'.$subtotal.'" checked></td>';
              echo '<td><img src="images/'.$row['image'].'" alt="" width="50" style="border-radius:5px;"></td>'; 
              
              echo '<td>'.$row['name'];
              if ($is_sale_item) echo '<span class="sale-badge">-'.$row['flash_sale_discount'].'%</span>';
              echo '</td>';                            
              
              echo '<td>';
              echo number_format($giaBan, 0).'₫';  
              if ($is_sale_item) echo '<span class="old-price">'.number_format($giaGoc, 0).'₫</span>';
              echo '</td>';        
              
              echo '<td>'.$qty.'</td>';                                    
              echo '<td><strong style="color:#d10024;">'.number_format($subtotal, 0).'₫</strong></td>';            
              echo '<td><a href="remove_cart.php?id='.$id.'" class="btn-cart" style="background:#dc3545; padding:5px 10px; font-size:12px;">Xóa</a></td>';
              echo '</tr>';
          }
      }

      echo '</table>';
      echo '<div class="total">Tổng tiền: <span id="display-total" style="color:#d10024; font-size: 22px;">'.number_format($total, 0).'₫</span></div>';

      echo '<br><div style="text-align:right;">';
      echo '<button type="submit" name="process_checkout" class="btn-cart" id="btn-checkout" style="padding: 12px 30px; font-size: 16px;">Tiến hành thanh toán</button>';
      echo '</div>';
      echo '</form>';
  }
  ?>
</div>

<?php include("footer.php"); ?>

<script>
// Xử lý logic chọn checkbox và tính tổng tiền
const checkAll = document.getElementById('checkAll');
const itemChecks = document.querySelectorAll('.item-check');
const displayTotal = document.getElementById('display-total');
const btnCheckout = document.getElementById('btn-checkout');

function calculateTotal() {
    let newTotal = 0;
    let checkedCount = 0;
    itemChecks.forEach(cb => {
        if (cb.checked) {
            newTotal += parseInt(cb.getAttribute('data-subtotal'));
            checkedCount++;
        }
    });
    
    displayTotal.innerText = new Intl.NumberFormat('vi-VN').format(newTotal) + '₫';
    
    btnCheckout.disabled = (checkedCount === 0);
    btnCheckout.style.opacity = (checkedCount === 0) ? '0.5' : '1';
    
    if(checkAll) {
        checkAll.checked = (checkedCount === itemChecks.length);
    }
}

if(checkAll) {
    checkAll.addEventListener('change', function() {
        itemChecks.forEach(cb => cb.checked = this.checked);
        calculateTotal();
    });
}

itemChecks.forEach(cb => {
    cb.addEventListener('change', calculateTotal);
});
</script>

</body>
</html>