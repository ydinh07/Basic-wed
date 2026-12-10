<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi thông báo</title>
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

        .hop-form {
            width: 320px;
            max-width: calc(100% - 48px);
            padding: 28px;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 16px #b8c8e0;
        }

        h1 {
            margin-top: 0;
            color: #2457a6;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input, textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 8px;
            border: 1px solid #b8c8e0;
            border-radius: 5px;
            font: inherit;
        }

        button {
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 6px;
            background-color: #2457a6;
            color: #ffffff;
            font: inherit;
            cursor: pointer;
        }

        button:hover {
            background-color: #173d79;
        }
    </style>
</head>
<body>
    <div class="hop-form">
        <h1>Gửi thông báo</h1>
        <form action="Xuly.php" method="post">
            <p>
                <label for="recipient">Nhập email hoặc số điện thoại:</label>
                <input id="recipient" name="recipient" type="text" required>
            </p>

            <p>
                <label for="msg">Nội dung thông báo:</label>
                <textarea id="msg" name="msg" rows="5" required></textarea>
            </p>

            <button type="submit">OK</button>
        </form>
    </div>
</body>
</html>
