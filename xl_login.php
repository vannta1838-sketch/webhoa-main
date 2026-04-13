<?php
session_start();
require_once 'connect.php';

// Lấy dữ liệu từ form
$username = $_POST['username'];
$password = $_POST['password'];

// Truy vấn thông tin tài khoản
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($link, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    // So sánh mật khẩu nhập vào với mật khẩu đã mã hóa trong CSDL
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role']; 

        // Phân quyền
        if ($row['role'] === 'admin') {
            echo "<script>window.location.href='admin/admin_dashboard.php';</script>";
        } else {
            echo "<script>window.location.href='index.php';</script>";
        }

    } else {
        echo "<script>alert('Sai mật khẩu'); window.location.href='login.php';</script>";
    }
} else {
    echo "<script>alert('Tài khoản không tồn tại'); window.location.href='login.php';</script>";
}
?>
