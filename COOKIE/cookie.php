<?php
// Phải đặt trước mọi output HTML
$expire = time() + 60 * 60 * 24 * 30; // 30 ngày

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    setcookie("fullname", $_POST["fullname"], $expire, "/");
    setcookie("email",    $_POST["email"],    $expire, "/");
    setcookie("address",  $_POST["address"],  $expire, "/");
    header("Location: " . $_SERVER["PHP_SELF"]); // để cookie có hiệu lực ngay
    exit;
}

$fullname = $_COOKIE["fullname"] ?? "";
$email    = $_COOKIE["email"]    ?? "";
$address  = $_COOKIE["address"]  ?? "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập Cookie</title>
    <style>
        body  { background: #ccffff; font-family: "Times New Roman", serif; }
        table { width: 98%; margin: 20px auto; border-spacing: 2px; background: #ffcc66; }
        th    { background: #990057; color: #fff; font-size: 28px; padding: 4px; }
        td.lb { width: 33%; color: #0000cc; font-weight: bold; font-size: 28px; }
        td.ip { padding: 2px; }
        input[type=text], input[type=email] {
            width: 95%; font-size: 24px; padding: 4px;
            background: #bde8dc; border: 3px solid #333;
        }
        td.btn { text-align: center; }
        .info { width: 98%; margin: 30px auto; padding: 14px; text-align: center;
                background: #00bfff; border: 3px solid #1e90ff; color: #fff; font-size: 28px; }
        .info a { color: #3300cc; }
    </style>
</head>
<body>
    <form method="post" action="">
        <table>
            <tr><th colspan="2">INFORMATION LOGIN</th></tr>
            <tr>
                <td class="lb">Fullname:</td>
                <td class="ip"><input type="text" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required></td>
            </tr>
            <tr>
                <td class="lb">Email:</td>
                <td class="ip"><input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></td>
            </tr>
            <tr>
                <td class="lb">Address</td>
                <td class="ip"><input type="text" name="address" value="<?= htmlspecialchars($address) ?>" required></td>
            </tr>
            <tr>
                <td class="btn" colspan="2"><button type="submit" style="font-size:22px;">Submit</button></td>
            </tr>
        </table>
    </form>

    <?php if ($fullname !== "" || $email !== "" || $address !== ""): ?>
        <div class="info">
            Thông tin khách hàng:<br>
            <?= htmlspecialchars($fullname) ?> - <?= htmlspecialchars($email) ?> - <?= htmlspecialchars($address) ?><br>
            <a href="thongtin.php">Click here!</a>
        </div>
    <?php endif; ?>
</body>
</html>