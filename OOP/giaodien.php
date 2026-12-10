<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Nhập thông tin sinh viên - OOP Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-success mb-4">Form nhập sinh viên (PHP OOP)</h2>
        <div class="card p-4 shadow-lg">
            <form action="result.php" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và tên:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Tuổi:</label>
                    <input type="number" name="age" id="age" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Tạo đối tượng sinh viên</button>
            </form>
        </div>
    </div>
</body>

</html>