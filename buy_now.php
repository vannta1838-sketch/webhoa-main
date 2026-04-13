<?php
session_start();

// reset giỏ mua ngay
$_SESSION['buy_now'] = [];

$id = $_GET['id'];

// chỉ mua 1 sản phẩm
$_SESSION['buy_now'][$id] = 1;

// chuyển sang checkout
header("Location: checkout.php?type=buy_now");
exit();