<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: #eef4ff;
            color: #24324a;
        }

        .hop-ket-qua {
            width: 320px;
            max-width: calc(100% - 48px);
            padding: 28px;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 16px #b8c8e0;
            text-align: center;
        }

        h1 {
            margin-top: 0;
            color: #2457a6;
        }

        p {
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        a {
            display: inline-block;
            margin-top: 12px;
            padding: 9px 18px;
            border-radius: 6px;
            background-color: #2457a6;
            color: #ffffff;
            text-decoration: none;
        }

        a:hover {
            background-color: #173d79;
        }
    </style>
</head>
<body>
    <div class="hop-ket-qua">
        <h1>Kết quả</h1>
        <p><?php echo htmlspecialchars($ketQua, ENT_QUOTES, "UTF-8"); ?></p>
        <?php if ($thanhCong) { ?>
            <p><strong>Nội dung:</strong> <?php echo htmlspecialchars($noiDung, ENT_QUOTES, "UTF-8"); ?></p>
        <?php } ?>
        <a href="UI.php">Quay lại</a>
    </div>
</body>
</html>
