<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) {
    die("Bạn chưa đăng nhập");
}

$user_id = $_SESSION['user_id'];

$product_id = intval($_POST['product_id']);
$order_id   = intval($_POST['order_id']);
$rating     = intval($_POST['rating']);
$comment    = mysqli_real_escape_string($link, $_POST['comment']);

// Check đã mua + đã giao
$check = mysqli_query($link, "
    SELECT * 
    FROM orders o
    JOIN order_details od ON o.id = od.order_id
    WHERE o.id = $order_id
    AND o.user_id = $user_id
    AND od.product_id = $product_id
    AND o.status = 'Đã giao'
");

if (mysqli_num_rows($check) == 0) {
    die("Bạn chưa mua sản phẩm này hoặc đơn chưa giao");
}

// Không cho đánh giá lại
$check2 = mysqli_query($link, "
    SELECT * FROM reviews 
    WHERE user_id = $user_id 
    AND product_id = $product_id
    AND order_id = $order_id
");

if (mysqli_num_rows($check2) > 0) {
    die("Bạn đã đánh giá sản phẩm này rồi");
}

//  Insert
mysqli_query($link, "
    INSERT INTO reviews (user_id, product_id, order_id, rating, comment)
    VALUES ($user_id, $product_id, $order_id, $rating, '$comment')
");

header("Location: review_order.php?order_id=$order_id");
exit;
exit();