<?php
session_start();

if (isset($_GET['id'])) {              // Kiểm tra nếu URL có truyền tham số 'id'
    $id = (int)$_GET['id'];            // Ép kiểu id về số nguyên để đảm bảo an toàn

    if (isset($_SESSION['cart'][$id])) {   // Kiểm tra nếu sản phẩm có tồn tại trong giỏ hàng
        unset($_SESSION['cart'][$id]);     // Xóa sản phẩm đó khỏi giỏ hàng
    }
}

header("Location: cart.php"); // Sau khi xóa xong, chuyển hướng về trang giỏ hàng
exit;                         // Kết thúc script để tránh thực thi thêm đoạn nào khác
