<?php
require_once 'connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Tài khoản admin mặc định: admin / 123456
    if ($username === 'admin' && $password === '123456') {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Sai thông tin tài khoản hoặc mật khẩu Quản trị!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập Quản Trị - Sơn Hà Cổ Vật</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-box { width: 100%; max-width: 400px; background: #1e1e1e; border: 1px solid #e74c3c; border-radius: 8px; padding: 30px; box-shadow: 0 4px 20px rgba(231,76,60,0.15); }
        h2 { color: #e74c3c; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #e74c3c; font-weight: 500; }
        input { width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: #fff; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #e74c3c; outline: none; }
        .btn { background: #e74c3c; color: #fff; border: none; padding: 12px; width: 100%; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background: #c0392b; }
        .error { color: #e74c3c; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .link-text { text-align: center; margin-top: 15px; font-size: 14px; }
        .link-text a { color: #d4af37; text-decoration: none; }
    </style>
</head>
<body>
<div class="auth-box">
    <h2>KHU VỰC QUẢN TRỊ ADMIN</h2>
    <?php if (!empty($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Tài khoản Admin:</label>
            <input type="text" name="username" required placeholder="Nhập tài khoản admin...">
        </div>
        <div class="form-group">
            <label>Mật khẩu:</label>
            <input type="password" name="password" required placeholder="Nhập mật khẩu admin...">
        </div>
        <button type="submit" class="btn">ĐĂNG NHẬP QUẢN TRỊ</button>
    </form>
    <div class="link-text">
        <a href="login.php">← Quay lại đăng nhập khách hàng</a>
    </div>
</div>
</body>
</html>