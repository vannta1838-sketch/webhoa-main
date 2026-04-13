<?php
$link = @mysqli_connect("localhost", "root", "", "webhoa") or die("Không thể kết nối đến CSDL!");
mysqli_set_charset($link, "utf8");
?>