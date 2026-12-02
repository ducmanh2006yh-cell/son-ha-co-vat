<?php
require_once 'connect.php';

// Kiểm tra quyền đăng nhập Admin
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: admin_login.php');
    exit();
}

$success = '';
$error = '';

// Xử lý XÓA cổ vật
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Đã xóa cổ vật thành công!';
    } else {
        $error = 'Không thể xóa cổ vật này.';
    }
}

// Xử lý THÊM cổ vật mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $title = trim($_POST['title'] ?? '');
    $category_id = $_POST['category_id'] ?? 1;
    $price = trim($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!empty($title) && !empty($price)) {
        $stmt = $pdo->prepare("INSERT INTO products (title, category_id, price, image, description) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $category_id, $price, $image, $description])) {
            $success = 'Thêm cổ vật mới thành công!';
        } else {
            $error = 'Lỗi khi thêm cổ vật.';
        }
    } else {
        $error = 'Vui lòng nhập đầy đủ tên và giá cổ vật!';
    }
}

// Lấy danh sách sản phẩm và danh mục
$products = $pdo->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Trị Hệ Thống - Sơn Hà Cổ Vật</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; }
        .admin-container { max-width: 1100px; margin: 20px auto; background: #1e1e1e; border: 1px solid #e74c3c; border-radius: 8px; padding: 30px; }
        h2, h3 { color: #e74c3c; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #333; font-size: 14px; }
        th { background: #2a2a2a; color: #e74c3c; }
        img.thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .form-box { background: #252525; padding: 20px; border-radius: 6px; margin-bottom: 30px; border: 1px solid #444; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; color: #d4af37; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 8px; background: #1e1e1e; border: 1px solid #444; color: #fff; border-radius: 4px; box-sizing: border-box; }
        .btn { background: #e74c3c; color: #fff; border: none; padding: 10px 20px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #c0392b; }
        .btn-logout { background: #444; color: #fff; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-size: 14px; }
        .btn-logout:hover { background: #555; }
        .alert-success { color: #2ecc71; margin-bottom: 15px; font-weight: bold; }
        .alert-error { color: #e74c3c; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="top-bar">
        <h2>⚡ BẢNG QUẢN TRỊ HỆ THỐNG CỔ VẬT</h2>
        <a href="logout.php" class="btn-logout">Đăng xuất Admin</a>
    </div>

    <?php if (!empty($success)): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert-error"><?php echo $error; ?></div><?php endif; ?>

    <!-- Form thêm cổ vật mới -->
    <div class="form-box">
        <h3>+ Đăng Tải / Thêm Cổ Vật Mới</h3>
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Tên cổ vật:</label>
                    <input type="text" name="title" required placeholder="Nhập tên cổ vật...">
                </div>
                <div class="form-group">
                    <label>Chọn Phố (Danh mục):</label>
                    <select name="category_id">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Định giá (VNĐ):</label>
                    <input type="number" name="price" required placeholder="Ví dụ: 15000000">
                </div>
                <div class="form-group">
                    <label>Đường dẫn hình ảnh (URL):</label>
                    <input type="text" name="image" placeholder="Dán link ảnh Unsplash vào đây...">
                </div>
            </div>
            <div class="form-group">
                <label>Mô tả chi tiết:</label>
                <textarea name="description" rows="2" placeholder="Ghi chú niên đại, xuất xứ..."></textarea>
            </div>
            <button type="submit" name="add_product" class="btn">ĐĂNG TẢI CỔ VẬT</button>
        </form>
    </div>

    <!-- Danh sách quản lý cổ vật -->
    <h3>Danh Sách Cổ Vật Đang Trưng Bày</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên cổ vật</th>
                <th>Phố</th>
                <th>Giá</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><img src="<?php echo escape($p['image']); ?>" alt="Ảnh" class="thumb"></td>
                <td><b><?php echo escape($p['title']); ?></b></td>
                <td><?php echo escape($p['cat_name']); ?></td>
                <td style="color: #d4af37;"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                <td>
                    <a href="admin.php?action=delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa cổ vật này không?');" style="color: #e74c3c; text-decoration: none; font-weight: bold;">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>