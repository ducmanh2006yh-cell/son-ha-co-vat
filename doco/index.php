<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    
    // Tương thích với cả cột 'title' hoặc 'name' trong database của bạn
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        $pName = $product['title'] ?? ($product['name'] ?? 'Cổ vật');
        $pPrice = $product['price'] ?? 0;
        $pImage = $product['image'] ?? '';

        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'], 
                'name' => $pName,
                'price' => $pPrice, 
                'image' => $pImage, 
                'quantity' => 1
            ];
        }
        $message = "Đã thêm '" . htmlspecialchars($pName) . "' vào giỏ giao dịch!";
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$keyword = trim($_GET['q'] ?? '');

$sql = "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];
if ($cat_id > 0) { $sql .= " AND p.category_id = ?"; $params[] = $cat_id; }
if (!empty($keyword)) { 
    // Tìm kiếm theo title hoặc name tùy cấu trúc bảng
    $sql .= " AND (p.title LIKE ? OR p.name LIKE ?)"; 
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sơn Hà Cổ Vật - Chợ Mua Bán & Trao Đổi Đồ Cổ</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main-layout { display: flex; max-width: 1300px; margin: 20px auto; gap: 20px; padding: 0 15px; }
        .sidebar { width: 260px; background: #1a1a1a; border: 1px solid #333; border-radius: 6px; padding: 15px; height: fit-content; }
        .sidebar h3 { color: #c5a059; border-bottom: 2px solid #c5a059; padding-bottom: 8px; margin-top: 0; font-size: 16px; }
        .sidebar ul { list-style: none; padding: 0; margin: 0; }
        .sidebar li { margin-bottom: 8px; }
        .sidebar li a { display: block; padding: 8px 10px; color: #ccc; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .sidebar li a:hover, .sidebar li a.active { background: #c5a059; color: #121212; font-weight: bold; }
        .content { flex: 1; }
        .alert { background: #2a2416; color: #c5a059; border: 1px solid #c5a059; padding: 12px; text-align: center; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .product-card { background: #1a1a1a; border: 1px solid #333; border-radius: 6px; padding: 12px; text-align: center; transition: 0.3s; }
        .product-card:hover { border-color: #c5a059; box-shadow: 0 4px 12px rgba(197, 160, 89, 0.2); }
        .product-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 4px; margin-bottom: 10px; background: #222; }
        .product-card h3 { font-size: 15px; margin: 8px 0; color: #f5f5f5; }
        .product-card .price { color: #d4af37; font-weight: bold; margin-bottom: 10px; font-size: 15px; }
        .btn-add { background: #c5a059; color: #121212; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; }
        .btn-add:hover { background: #e6c57d; }
    </style>
</head>
<body>
    <div class="top-header">
        <h1>🏺 SƠN HÀ CỔ VẬT</h1>
        <form action="index.php" method="GET" class="search-bar">
            <input type="text" name="q" placeholder="Tìm kiếm tên cổ vật..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">Tìm</button>
        </form>
        <div class="user-menu">
            <a href="post_item.php" style="background: #ffb703; color: #000; font-weight: bold;">📝 Đăng tin rao bán</a>
            <a href="cart.php">⚖️ Giỏ hàng (<?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>)</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color: #c5a059; font-weight: bold; margin-left: 10px;">Chào, <?php echo htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username']); ?></span>
                <a href="logout.php" style="background: #500; border-color: #700;">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php" style="background: #c5a059; color: #121212; font-weight: bold;">Đăng nhập / Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="main-layout">
        <div class="sidebar">
            <h3>🏛️ DANH MỤC PHỐ</h3>
            <ul>
                <li><a href="index.php" class="<?php echo ($cat_id == 0) ? 'active' : ''; ?>">📂 Tất cả cổ vật</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li><a href="index.php?cat=<?php echo $cat['id']; ?>" class="<?php echo ($cat_id == $cat['id']) ? 'active' : ''; ?>">🏮 <?php echo htmlspecialchars($cat['name']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="content">
            <?php if (!empty($message)): ?>
                <div class="alert">
                    <?php echo $message; ?> 
                    <a href="cart.php" style="color: #fff; text-decoration: underline; margin-left: 10px;">Xem giỏ hàng →</a>
                </div>
            <?php endif; ?>

            <?php if (empty($products)): ?>
                <p style="text-align: center; color: #888; padding: 40px;">Không tìm thấy cổ vật nào phù hợp!</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $p): 
                        $pName = $p['title'] ?? ($p['name'] ?? 'Cổ vật');
                        $pImage = $p['image'] ?? '';
                    ?>
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($pImage); ?>" alt="<?php echo htmlspecialchars($pName); ?>" onerror="this.src='https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=600'">
                            <h3><?php echo htmlspecialchars($pName); ?></h3>
                            <div class="price"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</div>
                            <form action="index.php?cat=<?php echo $cat_id; ?>" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                <button type="submit" name="add_to_cart" class="btn-add">Thỉnh vật phẩm</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>