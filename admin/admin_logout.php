<?php
session_start();

// Huỷ toàn bộ session
session_destroy();

// Chuyển hướng về trang đăng nhập admin
header("Location: admin_login.php");
exit();
?>