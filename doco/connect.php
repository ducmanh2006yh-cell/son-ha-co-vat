<?php
// Tự động nhận diện môi trường Chạy Local (XAMPP) hay Online (Hosting)
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    // Cấu hình trên XAMPP (Máy tính)
    $host = 'localhost';
    $dbname = 'antique_db'; 
    $username = 'root';
    $password = '';
} else {
    // Cấu hình trên Hosting InfinityFree (Online)[cite: 22]
    $host = 'sql312.infinityfree.com';[cite: 22]
    $dbname = 'if0_43340294_antique_db';[cite: 22]
    $username = 'if0_43340294';         [cite: 22]
    $password = 'RkoQveKzvZA';          [cite: 22]
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div style='color: red; border: 1px solid red; padding: 20px; margin: 20px; font-family: sans-serif;'>";
    echo "<h3>❌ Lỗi kết nối CSDL:</h3>";
    echo $e->getMessage();
    echo "</div>";
    exit();
}

// Hàm chống XSS an toàn
if (!function_exists('escape')) {
    function escape($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>