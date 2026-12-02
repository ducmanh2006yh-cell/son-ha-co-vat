<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xóa sạch toàn bộ phiên đăng nhập (cả khách hàng và admin)
session_unset();
session_destroy();

// Chuyển hướng về trang chủ
header('Location: index.php');
exit();
?>