<?php
// ===== XỬ LÝ FORM (phải đặt TRƯỚC mọi output HTML) =====
$expire = time() + 60 * 60 * 24 * 30; // cookie sống 30 ngày

// Khi nhấn Submit: lưu dữ liệu vào cookie
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    setcookie("fullname", $_POST["fullname"], $expire, "/");
    setcookie("email",    $_POST["email"],    $expire, "/");
    setcookie("address",  $_POST["address"],  $expire, "/");

    // Chuyển hướng để cookie có hiệu lực ngay và tránh gửi lại form khi F5
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// Khi nhấn Xóa: xóa cookie bằng cách đặt thời gian hết hạn trong quá khứ
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["clear"])) {
    setcookie("fullname", "", time() - 3600, "/");
    setcookie("email",    "", time() - 3600, "/");
    setcookie("address",  "", time() - 3600, "/");
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// Đọc dữ liệu từ cookie (nếu có)
$fullname = $_COOKIE["fullname"] ?? "";
$email    = $_COOKIE["email"]    ?? "";
$address  = $_COOKIE["address"]  ?? "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập Cookie PHP</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; }
        input[type=text], input[type=email] { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 8px 18px; cursor: pointer; }
        .result { margin-top: 24px; padding: 14px; border: 1px solid #4caf50; background: #f1fff1; }
    </style>
</head>
<body>
    <h2>Nhập thông tin</h2>

    <form method="post" action="">
        <label>Full name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <button type="submit" name="submit">Submit</button>
        <button type="submit" name="clear" formnovalidate>Xóa cookie</button>
    </form>

    <?php if ($fullname !== "" || $email !== "" || $address !== ""): ?>
        <div class="result">
            <h3>Thông tin đã lưu (từ cookie)</h3>
            <p><b>Full name:</b> <?= htmlspecialchars($fullname) ?></p>
            <p><b>Email:</b> <?= htmlspecialchars($email) ?></p>
            <p><b>Address:</b> <?= htmlspecialchars($address) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>