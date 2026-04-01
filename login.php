<?php
session_start();
require 'includes/db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $result = $stmt->fetch();

    if ($result && password_verify($pass, $result['password'])) {
        $_SESSION['user'] = $result['username'];
        echo "<script>alert('Đăng nhập thành công!'); window.location.href='welcome.php';</script>";
    } else {
        $error = "<div class='msg error'>Đăng nhập thất bại! Sai thông tin.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <form method="POST">
            <h2>Đăng Nhập</h2>
            <?php echo $error; ?>
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng Nhập</button>
            <p style="text-align:center">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        </form>
    </div>
</body>
</html>