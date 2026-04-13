<?php
session_start();                   
include("connect.php");             

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);        // Lấy họ tên
    $username = trim($_POST['username']);        // Lấy tên đăng nhập
    $email = trim($_POST['email']);              // Lấy email
    $password = trim($_POST['password']);        // Lấy mật khẩu
    $confirm = trim($_POST['confirm']);          // Lấy lại mật khẩu nhập lại

    // Kiểm tra mật khẩu khớp nhau
    if ($password !== $confirm) {
        echo "<script>alert('Mật khẩu không khớp'); window.history.back();</script>";
        exit;
    }

    // Kiểm tra trùng username hoặc email
    $check = mysqli_query($link, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Tên đăng nhập hoặc email đã tồn tại'); window.history.back();</script>";
        exit;
    }

    // Mã hóa mật khẩu để bảo mật
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Thêm người dùng mới vào CSDL
    $sql = "INSERT INTO users (fullname, username, email, password) 
            VALUES ('$fullname', '$username', '$email', '$password_hashed')";

    // Kiểm tra và phản hồi
    if (mysqli_query($link, $sql)) {
        echo "<script>alert('Đăng ký thành công!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi đăng ký'); window.history.back();</script>";
    }
}
?>
