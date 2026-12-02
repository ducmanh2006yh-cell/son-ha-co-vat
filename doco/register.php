<?php
require_once 'connect.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Tên tài khoản này đã tồn tại!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, $hashed_password])) {
                $success = 'Đăng ký thành công! Hãy <a href="login.php">đăng nhập ngay</a>.';
            } else {
                $error = 'Có lỗi xảy ra, vui lòng thử lại.';
            }
        }
    } else {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản - Sơn Hà Cổ Vật</title>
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
        .success { color: #2ecc71; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .link-text { text-align: center; margin-top: 15px; font-size: 14px; }
        .link-text a { color: #d4af37; text-decoration: none; }
    </style>
</head>
<body>
<div class="auth-box">
    <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
    <?php if (!empty($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Tên tài khoản:</label>
            <input type="text" name="username" required placeholder="Chọn tên tài khoản...">
        </div>
        <div class="form-group">
            <label>Mật khẩu:</label>
            <input type="password" name="password" required placeholder="Nhập mật khẩu...">
        </div>
        <button type="submit" class="btn">ĐĂNG KÝ</button>
    </form>
    <div class="link-text">
        Đã có tài khoản? <a href="login.php">Đăng nhập</a>
    </div>
</div>
</body>
</html>