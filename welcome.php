<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container" style="text-align:center">
        <h2>Xin chào, <?php echo $_SESSION['user']; ?>!</h2>
        <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
        <a href="logout.php"><button style="background-color: #dc3545;">Đăng xuất</button></a>
    </div>
</body>
</html>