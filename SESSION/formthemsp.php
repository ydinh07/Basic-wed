<?php
session_start(); // Phải đặt trước mọi nội dung HTML

// Khởi tạo mảng nếu chưa tồn tại
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// ===== XỬ LÝ POST (thêm / sửa / xóa) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action       = $_POST['action'] ?? '';
    $index        = $_POST['index'] ?? '';
    $productName  = trim($_POST['productName'] ?? '');
    $productPrice = $_POST['productPrice'] ?? '';

    // Dữ liệu hợp lệ: tên không rỗng, giá là số không âm
    $isValid = $productName !== '' && is_numeric($productPrice) && $productPrice >= 0;

    if ($action === 'add' && $isValid) {
        $_SESSION['products'][] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'update' && $isValid && isset($_SESSION['products'][$index])) {
        $_SESSION['products'][$index] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'delete' && isset($_SESSION['products'][$index])) {
        unset($_SESSION['products'][$index]);
    }

    // Chuyển hướng về chính file này (tránh gửi lại form khi F5)
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// ===== CHUẨN BỊ DỮ LIỆU HIỂN THỊ =====
$products = $_SESSION['products'];

// Kiểm tra có đang sửa sản phẩm nào không (?edit=0)
$editIndex = $_GET['edit'] ?? null;
$isEditing = $editIndex !== null && isset($products[$editIndex]);
$editName  = $isEditing ? $products[$editIndex]['name'] : '';
$editPrice = $isEditing ? $products[$editIndex]['price'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <h1><?= $isEditing ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h1>

    <form action="" method="post">
        <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'add' ?>">
        <?php if ($isEditing): ?>
            <input type="hidden" name="index" value="<?= htmlspecialchars($editIndex) ?>">
        <?php endif; ?>

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName"
               value="<?= htmlspecialchars($editName) ?>" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" min="0"
               value="<?= htmlspecialchars($editPrice) ?>" required>

        <button type="submit"><?= $isEditing ? 'Cập nhật' : 'Thêm sản phẩm' ?></button>
        <?php if ($isEditing): ?>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">Hủy</a>
        <?php endif; ?>
    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php if (empty($products)): ?>
                <li>Chưa có sản phẩm nào.</li>
            <?php else: ?>
                <?php foreach ($products as $index => $product): ?>
                    <li>
                        <?= htmlspecialchars($product['name']) ?> -
                        <?= htmlspecialchars($product['price']) ?> VNĐ

                        <a href="?edit=<?= $index ?>">Sửa</a>

                        <form action="" method="post" style="display:inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="index" value="<?= $index ?>">
                            <button type="submit">Xóa</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>