<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'connect.php';

$success = '';
$error = '';

// Lấy danh mục Phố
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_id = $_POST['category_id'] ?? 1;
    $price = trim($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    $image_path = '';

    // Xử lý upload file ảnh từ máy tính
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image_file']['tmp_name'];
        $fileName = $_FILES['image_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = 'images/';
            
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $image_path = $dest_path;
            } else {
                $error = 'Không thể di chuyển file tải lên.';
            }
        } else {
            $error = 'Chỉ chấp nhận file ảnh định dạng JPG, JPEG, PNG, WEBP!';
        }
    } else {
        $error = 'Vui lòng chọn một hình ảnh cổ vật từ máy tính!';
    }

    if (empty($error) && !empty($title) && !empty($price)) {
        $stmt = $pdo->prepare("INSERT INTO products (title, category_id, price, image, description) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $category_id, $price, $image_path, $description])) {
            $success = 'Đăng tải cổ vật thành công lên hệ thống!';
        } else {
            $error = 'Lỗi cơ sở dữ liệu khi đăng tin.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Tin Cổ Vật - Sơn Hà Cổ Vật</title>
    <style>
        * { box-sizing: border-box; }
        body { 
            background-color: #121212; 
            color: #e0e0e0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 20px; 
            -webkit-font-smoothing: antialiased;
        }
        .post-container { 
            max-width: 600px; 
            margin: 40px auto; 
            background: #1e1e1e; 
            border: 1px solid #d4af37; 
            border-radius: 8px; 
            padding: 30px; 
            box-shadow: 0 4px 20px rgba(212,175,55,0.15); 
        }
        h2 { color: #d4af37; text-align: center; margin-bottom: 25px; font-weight: 600; letter-spacing: 0.5px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; color: #d4af37; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"], select, textarea, input[type="file"] { 
            width: 100%; 
            padding: 11px; 
            background: #2a2a2a; 
            border: 1px solid #444; 
            color: #fff; 
            border-radius: 6px; 
            font-size: 14px;
            font-family: inherit;
        }
        input[type="file"] { padding: 8px; cursor: pointer; color: #ccc; }
        input:focus, select:focus, textarea:focus { border-color: #d4af37; outline: none; box-shadow: 0 0 5px rgba(212,175,55,0.3); }
        .btn-submit { 
            background: #d4af37; 
            color: #121212; 
            border: none; 
            padding: 12px; 
            width: 100%; 
            font-size: 16px; 
            font-weight: bold; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: 0.3s; 
            margin-top: 10px; 
        }
        .btn-submit:hover { background: #f39c12; }
        .error { color: #e74c3c; background: rgba(231,76,60,0.1); padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        .success { color: #2ecc71; background: rgba(46,204,113,0.1); padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        .back-link { display: inline-block; margin-top: 15px; color: #d4af37; text-decoration: none; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="post-container">
    <h2>ĐĂNG TIN MUA BÁN & TRAO ĐỔI CỔ VẬT</h2>

    <?php if (!empty($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tiêu đề cổ vật:</label>
            <input type="text" name="title" required placeholder="Nhập tên cổ vật...">
        </div>

        <div class="form-group">
            <label>Chuyên mục Phố:</label>
            <select name="category_id">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Định giá mong muốn (VNĐ):</label>
            <input type="number" name="price" required placeholder="Ví dụ: 15000000">
        </div>

        <div class="form-group">
            <label>Tải hình ảnh từ máy tính:</label>
            <input type="file" name="image_file" accept="image/*" required>
            <small style="color: #aaa; display: block; margin-top: 5px;">Hỗ trợ định dạng: .jpg, .jpeg, .png, .webp</small>
        </div>

        <div class="form-group">
            <label>Mô tả chi tiết:</label>
            <textarea name="description" rows="3" placeholder="Nhập niên đại, chất liệu, tình trạng cổ vật..."></textarea>
        </div>

        <button type="submit" class="btn-submit">Đăng Tin Lên Chợ</button>
    </form>

    <div style="text-align: center;">
        <a href="index.php" class="back-link">← Quay về Trang chủ</a>
    </div>
</div>

</body>
</html>