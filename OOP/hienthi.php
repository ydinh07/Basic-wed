<?php
require_once 'xuli.php';

// ◆ Nhận dữ liệu từ form
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? 0;

// ◆ Tạo đối tượng sinh viên (constructor chạy tự động)
$student = new Student($name, $age);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Kết quả - Sinh viên OOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-info mb-4">Kết quả sau khi khởi tạo đối tượng</h2>
        <?php $student->showInfo(); ?>
        <a href="index.php" class="btn btn-secondary mt-3"> Nhập lại</a>
    </div>
</body>

</html>