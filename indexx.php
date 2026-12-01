<?php
// =====================================================
// WEBSITE QUẢN LÝ SẢN PHẨM ÁO DÀI - CHỈ CẦN 1 FILE PHP
// Dữ liệu được lưu trong products.json (tự tạo lần đầu).
// =====================================================

$file = __DIR__ . "/products.json";

// 1. Dữ liệu mẫu và hình ảnh được nhúng trực tiếp trong file PHP
$defaultProducts = [
        [
            'id' => 1,
            'name' => 'Áo dài thêu hoa tiết vtc',
            'price' => 122000,
            'image' => 'https://i.pinimg.com/1200x/d9/7d/b1/d97db161990f7b79f9db3b8cb7a46a1d.jpg'
        ],
        [
            'id' => 2,
            'name' => 'Áo dài truyền thống',
            'price' => 400000,
            'image' => 'https://i.pinimg.com/1200x/7d/ec/c0/7decc0cbc1bb18cee4d17bec4f6c4ff5.jpg'
        ],
        [
            'id' => 3,
            'name' => 'Áo dài',
            'price' => 350000,
            'image' => 'https://i.pinimg.com/736x/2d/b7/f9/2db7f9e8f8d673b483547ef937176546.jpg'
            ],
        [
            'id' => 4,
            'name' => 'Áo dài hiện đại',
            'price' => 564000,
            'image' => 'https://i.pinimg.com/1200x/20/57/05/205705a311165918dccc20189998dc65.jpg'
        ]

// 2. Đọc JSON. Nếu chưa có file JSON thì tự tạo.
function readProducts($file, $defaultProducts) {
    if (!file_exists($file)) {
        file_put_contents(
            $file,
            json_encode($defaultProducts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    $json = file_get_contents($file);
    $products = json_decode($json, true);

    return is_array($products) ? $products : [];
}

// 3. Ghi dữ liệu vào JSON
function saveProducts($file, $products) {
    file_put_contents(
        $file,
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

// Hàm chống lỗi khi hiển thị dữ liệu
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$products = readProducts($file, $defaultProducts);

// 4. XỬ LÝ THÊM - SỬA - XÓA BẰNG POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // THÊM SẢN PHẨM
    if ($action === "add") {
        $name = trim($_POST["name"] ?? "");
        $price = (int)($_POST["price"] ?? 0);
        $image = trim($_POST["image"] ?? "");

        if ($name !== "" && $price >= 0 && $image !== "") {
            $newId = 1;
            foreach ($products as $item) {
                $newId = max($newId, (int)$item["id"] + 1);
            }

            $products[] = [
                "id" => $newId,
                "name" => $name,
                "price" => $price,
                "image" => $image
            ];

            saveProducts($file, $products);
        }

        header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
        exit;
    }

    // SỬA SẢN PHẨM
    if ($action === "edit") {
        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $price = (int)($_POST["price"] ?? 0);
        $image = trim($_POST["image"] ?? "");

        foreach ($products as &$item) {
            if ((int)$item["id"] === $id) {
                if ($name !== "" && $price >= 0 && $image !== "") {
                    $item["name"] = $name;
                    $item["price"] = $price;
                    $item["image"] = $image;
                }
                break;
            }
        }
        unset($item);

        saveProducts($file, $products);
        header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
        exit;
    }

    // XÓA SẢN PHẨM
    if ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);

        $products = array_values(array_filter($products, function ($item) use ($id) {
            return (int)$item["id"] !== $id;
        }));

        saveProducts($file, $products);
        header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
        exit;
    }
}

// 5. TÌM SẢN PHẨM ĐỂ HIỂN THỊ TRONG FORM SỬA
$editProduct = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];

    foreach ($products as $item) {
        if ((int)$item["id"] === $editId) {
            $editProduct = $item;
            break;
        }
    }
}

// 6. TÌM KIẾM SẢN PHẨM
$keyword = trim($_GET["search"] ?? "");
$filteredProducts = $products;

if ($keyword !== "") {
    $filteredProducts = array_values(array_filter($products, function ($item) use ($keyword) {
        return stripos($item["name"], $keyword) !== false;
    }));
}

// 7. PHÂN TRANG: TRƯỚC - SỐ TRANG Ở GIỮA - SAU
$perPage = 4;
$totalProducts = count($filteredProducts);
$totalPages = max(1, (int)ceil($totalProducts / $perPage));

$currentPage = max(1, (int)($_GET["page"] ?? 1));
$currentPage = min($currentPage, $totalPages);

$start = ($currentPage - 1) * $perPage;
$showProducts = array_slice($filteredProducts, $start, $perPage);

// Giữ từ khóa tìm kiếm khi chuyển trang
function pageUrl($page, $keyword) {
    return "?page=" . $page . "&search=" . urlencode($keyword);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sản phẩm bán chạy</title>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        padding: 30px;
        background: #fff;
        color: #20243a;
        font-family: Arial, sans-serif;
    }
    .container { max-width: 1200px; margin: auto; }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }
    h2 {
        margin: 0;
        font-family: Georgia, serif;
        font-weight: normal;
        color: #25233e;
    }
    .tools {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    input, button, .btn, select {
        padding: 10px 13px;
        border: 1px solid #dcd8e9;
        border-radius: 6px;
        background: white;
        font-size: 14px;
    }
    input { width: 100%; }
    button, .btn { cursor: pointer; text-decoration: none; }
    .primary {
        background: #8065c8;
        border-color: #8065c8;
        color: white;
    }
    .products {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }
    .card {
        border: 1px solid #e1dfeb;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        box-shadow: 0 2px 9px rgba(40, 30, 80, .06);
    }
    .card img {
        display: block;
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #f5f3f8;
    }
    .product-name {
        min-height: 22px;
        margin: 12px 0 7px;
        font-weight: bold;
    }
    .price {
        margin: 0 0 12px;
        color: #8065c8;
        font-size: 20px;
        font-weight: bold;
    }
    .actions {
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .actions .btn, .actions button {
        padding: 8px 10px;
        font-size: 13px;
    }
    .view { color: #6045b4; }
    .edit { color: #6045b4; }
    .delete { color: #e32626; border-color: #f0caca; }
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 28px 0;
    }
    .pagination a {
        padding: 10px 15px;
        border: 1px solid #dedbea;
        border-radius: 7px;
        color: #40376a;
        text-decoration: none;
    }
    .pagination a.active {
        color: white;
        background: #8065c8;
        border-color: #8065c8;
    }
    .summary {
        text-align: right;
        color: #6045b4;
        margin: 18px 0 30px;
    }
    .editor {
        max-width: 600px;
        margin: 30px auto;
        padding: 20px;
        border: 1px solid #e1dfeb;
        border-radius: 10px;
    }
    .editor h3 { margin-top: 0; }
    .editor label {
        display: block;
        margin: 12px 0 6px;
    }
    .editor button { margin-top: 15px; }
    .empty {
        padding: 35px;
        text-align: center;
        border: 1px dashed #ccc;
        border-radius: 8px;
    }
    @media (max-width: 900px) {
        .products { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 520px) {
        body { padding: 15px; }
        .products { grid-template-columns: 1fr; }
        .card img { height: 330px; }
        .tools { width: 100%; }
        .tools form, .tools input { flex: 1; }
    }
</style>
</head>
<body>
<div class="container">

    <div class="header">
        <h2>★ Sản phẩm bán chạy</h2>

        <div class="tools">
            <!-- TÌM KIẾM -->
            <form method="get">
                <input type="text" name="search"
                       placeholder="Tìm sản phẩm..."
                       value="<?= e($keyword) ?>">
                <button type="submit">Tìm</button>
            </form>

            <a href="#form-san-pham" class="btn primary">+ Thêm sản phẩm</a>
        </div>
    </div>

    <!-- HIỂN THỊ SẢN PHẨM -->
    <?php if (count($showProducts) > 0): ?>
        <div class="products">
            <?php foreach ($showProducts as $item): ?>
                <div class="card">
                    <img src="<?= e($item["image"]) ?>"
                         alt="<?= e($item["name"]) ?>">

                    <p class="product-name"><?= e($item["name"]) ?></p>

                    <p class="price">
                        <?= number_format((int)$item["price"], 0, ",", ".") ?>đ
                    </p>

                    <div class="actions">
                        <a class="btn view" href="<?= e($item["image"]) ?>" target="_blank">Xem</a>

                        <a class="btn edit"
                           href="?edit=<?= (int)$item["id"] ?>#form-san-pham">Sửa</a>

                        <form method="post"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$item["id"] ?>">
                            <button class="delete" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty">Không tìm thấy sản phẩm.</div>
    <?php endif; ?>

    <!-- PHÂN TRANG: TRƯỚC - Ở GIỮA - SAU -->
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="<?= e(pageUrl($currentPage - 1, $keyword)) ?>">« Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="<?= $i === $currentPage ? 'active' : '' ?>"
               href="<?= e(pageUrl($i, $keyword)) ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= e(pageUrl($currentPage + 1, $keyword)) ?>">Sau »</a>
        <?php endif; ?>
    </div>

    <p class="summary">
        Tổng: <?= $totalProducts ?> sản phẩm |
        Đang hiển thị:
        <?= $totalProducts > 0 ? $start + 1 : 0 ?>
        - <?= min($start + $perPage, $totalProducts) ?>
    </p>

    <!-- FORM THÊM / SỬA SẢN PHẨM -->
    <div class="editor" id="form-san-pham">
        <h3><?= $editProduct ? "Sửa sản phẩm" : "Thêm sản phẩm mới" ?></h3>

        <form method="post">
            <input type="hidden"
                   name="action"
                   value="<?= $editProduct ? 'edit' : 'add' ?>">

            <?php if ($editProduct): ?>
                <input type="hidden" name="id"
                       value="<?= (int)$editProduct["id"] ?>">
            <?php endif; ?>

            <label>Tên sản phẩm</label>
            <input type="text" name="name" required
                   value="<?= e($editProduct["name"] ?? "") ?>"
                   placeholder="Nhập tên sản phẩm">

            <label>Giá sản phẩm (VNĐ)</label>
            <input type="number" name="price" min="0" required
                   value="<?= e($editProduct["price"] ?? "") ?>"
                   placeholder="Nhập giá">

            <label>Đường dẫn hình ảnh</label>
            <input type="text" name="image" required
                   value="<?= e($editProduct["image"] ?? "") ?>"
                   placeholder="Dán URL hình ảnh hoặc đường dẫn ảnh">

            <button class="primary" type="submit">
                <?= $editProduct ? "Lưu thay đổi" : "Thêm sản phẩm" ?>
            </button>

            <?php if ($editProduct): ?>
                <a class="btn" href="index.php">Hủy</a>
            <?php endif; ?>
        </form>
    </div>

</div>
</body>
</html>
