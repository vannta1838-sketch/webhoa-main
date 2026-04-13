<?php
session_start();

if (isset($_POST['qty'])) { // Kiểm tra nếu dữ liệu gửi lên có tồn tại mảng 'qty' (gồm id => số lượng)
    
    // Duyệt qua từng phần tử trong mảng số lượng để cập nhật lại
    foreach ($_POST['qty'] as $id => $quantity) {
        $id = (int)$id;           // Ép kiểu id sản phẩm về số nguyên
        $quantity = (int)$quantity; // Ép kiểu số lượng về số nguyên

        if ($quantity <= 0) {             // Nếu số lượng nhỏ hơn hoặc bằng 0
            unset($_SESSION['cart'][$id]); // Xóa sản phẩm đó khỏi giỏ hàng
        } else {
            $_SESSION['cart'][$id] = $quantity; // Ngược lại, cập nhật số lượng mới vào giỏ hàng
        }
    }
}

header("Location: cart.php"); 
exit; 