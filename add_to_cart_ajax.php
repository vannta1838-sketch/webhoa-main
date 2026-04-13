<?php
session_start();
include("connect.php");

// Kiểm tra nếu có dữ liệu id sản phẩm được gửi từ AJAX qua phương thức POST
if (isset($_POST['id'])) {
    $id = (int)$_POST['id']; // Ép kiểu dữ liệu id thành số nguyên để đảm bảo an toàn

    // Truy vấn thông tin sản phẩm từ CSDL dựa trên id
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($link, $sql); // Thực hiện truy vấn

    // Nếu sản phẩm tồn tại trong CSDL (kết quả trả về có ít nhất 1 dòng)
    if (mysqli_num_rows($result) > 0) {
        // Nếu sản phẩm đã có trong giỏ hàng thì tăng số lượng lên 1
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            // Nếu chưa có, thêm sản phẩm vào giỏ hàng với số lượng là 1
            $_SESSION['cart'][$id] = 1;
        }
    }

    // Tính tổng số lượng sản phẩm trong giỏ hàng hiện tại
    $total = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $total += $qty; // Cộng dồn từng số lượng sản phẩm
    }

    echo $total;
}

if(isset($_GET['redirect']) && $_GET['redirect'] == 'checkout'){
    header("Location: checkout.php");
    exit();
}