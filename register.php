<?php
require 'includes/db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Băm mật khẩu

    try {
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$user, $pass]);
        $message = "<div class='msg success'>Đăng ký thành công! <a href='login.php'>Đăng nhập</a></div>";
    } catch(PDOException $e) {
        $message = "<div class='msg error'>Lỗi: Tên đăng nhập đã tồn tại!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <form method="POST">
            <h2>Đăng Ký</h2>
            <?php echo $message; ?>
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Tạo tài khoản</button>
            <p style="text-align:center">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        </form>
    </div>
</body>
</html>