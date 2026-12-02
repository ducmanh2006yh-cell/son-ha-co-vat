<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
require_once 'connect.php';

// Xử lý xóa sản phẩm khỏi giỏ hàng (nếu có)
if (isset($_GET['action']) && $_GET['action'] === 'remove') {
    $id = $_GET['id'] ?? 0;
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php');
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng Giao Dịch - Sơn Hà Cổ Vật</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; }
        .cart-container { max-width: 900px; margin: 40px auto; background: #1e1e1e; border: 1px solid #d4af37; border-radius: 8px; padding: 30px; box-shadow: 0 4px 20px rgba(212,175,55,0.15); }
        h2 { color: #d4af37; text-align: center; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #333; }
        th { color: #d4af37; background: #252525; }
        img.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #444; }
        .total-box { font-size: 18px; color: #d4af37; font-weight: bold; text-align: right; margin-bottom: 20px; }
        .btn-checkout { background: #d4af37; color: #121212; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-checkout:hover { background: #f39c12; }
        .btn-back { color: #d4af37; text-decoration: none; font-size: 14px; display: inline-block; margin-bottom: 15px; }
        .btn-back:hover { text-decoration: underline; }
        .empty-cart { text-align: center; padding: 40px; color: #888; font-size: 16px; }
    </style>
</head>
<body>

<div class="cart-container">
    <a href="index.php" class="btn-back">← Quay lại kho tàng cổ vật</a>
    <h2>GIỎ HÀNG GIAO DỊCH</h2>

    <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <p>Giỏ hàng của bạn đang trống!</p>
            <br>
            <a href="index.php" class="btn-checkout">Khám phá kho tàng ngay</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên cổ vật</th>
                    <th>Giá</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $id => $item): ?>
                <tr>
                    <td><img src="<?php echo escape($item['image']); ?>" alt="Cổ vật" class="product-img"></td>
                    <td style="text-align: left;"><?php echo escape($item['name']); ?></td>
                    <td style="color: #d4af37;"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td style="color: #2ecc71; font-weight: bold;"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</td>
                    <td><a href="cart.php?action=remove&id=<?php echo $id; ?>" style="color: #e74c3c; text-decoration: none; font-weight: bold;">Xóa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            Tổng tiền: <span style="color: #fff;"><?php echo number_format($total_amount, 0, ',', '.'); ?> VNĐ</span>
        </div>

        <div style="text-align: right;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Đã đăng nhập -> Cho phép sang trang thanh toán -->
                <a href="checkout.php" class="btn-checkout">Tiến hành giao dịch →</a>
            <?php else: ?>
                <!-- Chưa đăng nhập -> Bấm vào sẽ ép chuyển hướng sang trang đăng nhập -->
                <a href="login.php" class="btn-checkout" onclick="alert('Vui lòng đăng nhập tài khoản để tiến hành thanh toán!');">Tiến hành giao dịch →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>