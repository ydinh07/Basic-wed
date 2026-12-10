<?php
$fullname = $_COOKIE["fullname"] ?? "";
$email    = $_COOKIE["email"]    ?? "";
$address  = $_COOKIE["address"]  ?? "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin từ Cookie</title>
    <style>
        body { background: #ccffff; font-family: "Times New Roman", serif; font-size: 26px; text-align: center; }
        .box { width: 80%; margin: 60px auto; padding: 20px; background: #00bfff; border: 3px solid #1e90ff; color: #fff; }
        a { color: #3300cc; }
    </style>
</head>
<body>
    <div class="box">
        <?php if ($fullname === "" && $email === "" && $address === ""): ?>
            Chưa có thông tin trong cookie.
        <?php else: ?>
            <b>Thông tin đọc từ cookie</b><br>
            Fullname: <?= htmlspecialchars($fullname) ?><br>
            Email: <?= htmlspecialchars($email) ?><br>
            Address: <?= htmlspecialchars($address) ?>
        <?php endif; ?>
        <br><br><a href="cookie.php">&laquo; Quay lại</a>
    </div>
</body>
</html>