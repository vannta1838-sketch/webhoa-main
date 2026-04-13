<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $pid = (int)$_POST['product_id'];
    $uid = (int)$_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($link, $_POST['comment']);

    $sql = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ($pid, $uid, $rating, '$comment')";
    
    if (mysqli_query($link, $sql)) {
        header("Location: product_detail.php?id=$pid&review=success");
    } else {
        echo "Lỗi: " . mysqli_error($link);
    }
} else {
    header("Location: index.php");
}
?>