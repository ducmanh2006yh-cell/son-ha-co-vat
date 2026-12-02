<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'connect.php';

// Kiểm tra giỏ hàng
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}

$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

$success = false;
$order_id = 0;

if (isset($_POST['place_order'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'cod';

    if (!empty($name) && !empty($phone) && !empty($address)) {
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, note, total_amount) VALUES (?, ?, ?, ?, ?)");
        $note = "Thanh toán: " . ($payment_method === 'qr' ? 'Chuyển khoản QR' : 'COD (Tiền mặt)');
        if ($stmt->execute([$name, $phone, $address, $note, $total_amount])) {
            $order_id = $pdo->lastInsertId();
            unset($_SESSION['cart']);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán - Sơn Hà Cổ Vật</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; }
        .checkout-container { max-width: 800px; margin: 40px auto; background: #1e1e1e; border: 1px solid #d4af37; border-radius: 8px; padding: 30px; box-shadow: 0 4px 20px rgba(212,175,55,0.15); }
        h2 { color: #d4af37; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #d4af37; font-weight: 500; }
        input[type="text"], textarea { width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: #fff; border-radius: 4px; box-sizing: border-box; }
        input[type="text"]:focus, textarea:focus { border-color: #d4af37; outline: none; }
        .payment-methods { margin: 20px 0; padding: 15px; background: #252525; border-radius: 6px; border: 1px solid #333; }
        .payment-methods label { display: inline-block; margin-right: 20px; color: #fff; cursor: pointer; font-weight: normal; }
        .btn-submit { background: #d4af37; color: #121212; border: none; padding: 12px 20px; width: 100%; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #f39c12; }
        .qr-box { text-align: center; margin-top: 15px; padding: 15px; background: #fff; border-radius: 6px; display: none; color: #000; }
        .qr-box img { max-width: 200px; height: auto; border: 2px solid #d4af37; border-radius: 4px; }
        .total-box { font-size: 18px; color: #d4af37; font-weight: bold; margin-bottom: 20px; text-align: right; border-bottom: 1px solid #333; padding-bottom: 10px; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>XÁC NHẬN THANH TOÁN GIAO DỊCH</h2>

    <?php if ($success): ?>
        <div style="text-align: center; padding: 30px;">
            <h3 style="color: #2ecc71;">🎉 Đặt hàng thành công!</h3>
            <p>Mã đơn hàng của bạn: <b>#<?php echo $order_id; ?></b></p>
            <p>Cảm ơn bạn đã giao dịch tại <b>Sơn Hà Cổ Vật</b>. Chúng tôi sẽ liên hệ xác nhận sớm nhất.</p>
            <br>
            <a href="index.php" style="background: #d4af37; color: #121212; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">Quay về trang chủ</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="total-box">
                Tổng giá trị giao dịch: <span style="color: #fff;"><?php echo number_format($total_amount, 0, ',', '.'); ?> VNĐ</span>
            </div>

            <div class="form-group">
                <label>Họ và tên người nhận:</label>
                <input type="text" name="name" required placeholder="Nhập họ tên đầy đủ...">
            </div>

            <div class="form-group">
                <label>Số điện thoại liên hệ:</label>
                <input type="text" name="phone" required placeholder="Nhập số điện thoại...">
            </div>

            <div class="form-group">
                <label>Địa chỉ nhận vật phẩm / giao hàng:</label>
                <textarea name="address" rows="3" required placeholder="Nhập số nhà, tên đường, phường/xã, tỉnh/thành phố..."></textarea>
            </div>

            <div class="payment-methods">
                <label style="font-weight: bold; display: block; margin-bottom: 10px; color: #d4af37;">Chọn phương thức thanh toán:</label>
                <label><input type="radio" name="payment_method" value="cod" checked onclick="togglePayment('cod')"> COD (Thanh toán khi nhận hàng)</label>
                <label><input type="radio" name="payment_method" value="qr" onclick="togglePayment('qr')"> Chuyển khoản quét mã QR</label>
                
                <!-- Khu vực hiển thị mã QR tự động qua VietQR -->
                <div id="qrContainer" class="qr-box">
                    <p style="margin: 0 0 10px 0; font-weight: bold; color: #333;">Quét mã QR bằng App Ngân hàng bất kỳ:</p>
                    <!-- Sử dụng api vietqr miễn phí: Thay STK, Tên ngân hàng, Chủ tài khoản của bạn vào đây -->
                    <img id="qrImage" src="" alt="Mã QR Chuyển Khoản">
                    <p style="margin: 8px 0 0 0; font-size: 13px; color: #555;">Nội dung chuyển khoản: <b>THANH TOAN DON HANG CO VAT</b></p>
                </div>
            </div>

            <button type="submit" name="place_order" class="btn-submit" id="submitBtn">XÁC NHẬN ĐẶT HÀNG (COD)</button>
        </form>
    <?php endif; ?>
</div>

<script>
function togglePayment(method) {
    const qrContainer = document.getElementById('qrContainer');
    const submitBtn = document.getElementById('submitBtn');
    const totalAmount = <?php echo $total_amount; ?>;

    if (method === 'qr') {
        qrContainer.style.display = 'block';
        // Cấu hình VietQR: Thay BIDV/VCB/MB..., số tài khoản và tên chủ thẻ của bạn ở đây
        // Cú pháp: https://img.vietqr.io/image/[MÃ_NGÂN_HÀNG]-[SỐ_TÀI_KHOẢN]-compact2.jpg?amount=[SỀN]&addInfo=[NỘI_DUNG]
        // Ví dụ dùng MBBank (MB): Số tài khoản 0123456789
        const bankId = "MB"; // Mã ngân hàng (ví dụ: MB, VCB, BIDV, TCB...)
        const accNo = "0123456789"; // Số tài khoản nhận tiền của bạn
        const template = "compact2";
        
        document.getElementById('qrImage').src = `https://img.vietqr.io/image/${bankId}-${accNo}-${template}.jpg?amount=${totalAmount}&addInfo=Thanh%20toan%20don%20hang%20co%20vat`;
        
        submitBtn.innerText = "XÁC NHẬN ĐÃ CHUYỂN KHOẢN";
    } else {
        qrContainer.style.display = 'none';
        submitBtn.innerText = "XÁC NHẬN ĐẶT HÀNG (COD)";
    }
}
</script>

</body>
</html>