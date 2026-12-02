<?php
require_once 'connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập Khách Hàng - Sơn Hà Cổ Vật</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-box { width: 100%; max-width: 400px; background: #1e1e1e; border: 1px solid #d4af37; border-radius: 8px; padding: 30px; box-shadow: 0 4px 20px rgba(212,175,55,0.15); }
        h2 { color: #d4af37; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #d4af37; font-weight: 500; }
        input { width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: #fff; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #d4af37; outline: none; }
        .btn { background: #d4af37; color: #121212; border: none; padding: 12px; width: 100%; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background: #f39c12; }
        .error { color: #e74c3c; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .link-text { text-align: center; margin-top: 15px; font-size: 14px; }
        .link-text a { color: #d4af37; text-decoration: none; }
        .link-text a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="auth-box">
    <h2>ĐĂNG NHẬP KHÁCH HÀNG</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Tên tài khoản:</label>
            <input type="text" name="username" required placeholder="Nhập tài khoản...">
        </div>
        <div class="form-group">
            <label>Mật khẩu:</label>
            <input type="password" name="password" required placeholder="Nhập mật khẩu...">
        </div>
        <button type="submit" class="btn">ĐĂNG NHẬP</button>
    </form>
    <div class="link-text">
        Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a><br><br>
        <a href="admin_login.php" style="color: #aaa; font-size: 12px;">👉 Chuyển sang đăng nhập Quản trị viên (Admin)</a>
    </div>
</div>
</body>
</html>