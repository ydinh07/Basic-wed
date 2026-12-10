<?php
// =====================================================
// WEBSITE QUẢN LÝ SẢN PHẨM ÁO DÀI - CHỈ CẦN 1 FILE PHP
// Dữ liệu được lưu trong products.json (tự tạo lần đầu).
// =====================================================

$file = __DIR__ . "/products.json";

// 1. Dữ liệu mẫu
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
];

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
$baseUrl = strtok($_SERVER["REQUEST_URI"], "?");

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

        header("Location: " . $baseUrl);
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
        header("Location: " . $baseUrl);
        exit;
    }

    // XÓA SẢN PHẨM
    if ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);

        $products = array_values(array_filter($products, function ($item) use ($id) {
            return (int)$item["id"] !== $id;
        }));

        saveProducts($file, $products);
        header("Location: " . $baseUrl);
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

// 7. PHÂN TRANG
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
<title>Quản lý sản phẩm áo dài</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #f4f6f5;
        --surface: #ffffff;
        --ink: #16222b;
        --muted: #5f6d73;
        --line: #dde3e0;
        --jade: #1f6f5c;
        --jade-dark: #16584a;
        --jade-soft: #e3f0ec;
        --danger: #b3261e;
        --danger-soft: #fbeceb;
        --serif: "Cormorant Garamond", Georgia, "Times New Roman", serif;
        --sans: "Be Vietnam Pro", "Segoe UI", system-ui, Arial, sans-serif;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        background: var(--bg);
        color: var(--ink);
        font-family: var(--sans);
        font-size: 15px;
        line-height: 1.5;
    }

    a { color: inherit; }

    :focus-visible {
        outline: 2px solid var(--jade);
        outline-offset: 2px;
    }

    /* ---------- Thanh đầu trang ---------- */
    .topbar {
        background: var(--ink);
        color: #fff;
    }
    .topbar-inner {
        max-width: 1200px;
        margin: auto;
        padding: 18px 24px;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .brand {
        font-family: var(--serif);
        font-size: 28px;
        font-weight: 600;
        letter-spacing: .3px;
    }
    .topbar-note { color: #aebcc2; font-size: 14px; }

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 32px 24px 64px;
    }

    /* ---------- Tiêu đề + công cụ ---------- */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }
    h1 {
        margin: 0;
        font-family: var(--serif);
        font-size: 40px;
        font-weight: 700;
        line-height: 1.1;
    }
    .header p { margin: 6px 0 0; color: var(--muted); }

    .tools {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .search {
        display: flex;
        gap: 8px;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--line);
        border-radius: 6px;
        background: var(--surface);
        color: var(--ink);
        font: inherit;
    }
    input::placeholder { color: #93a0a5; }
    input:focus { border-color: var(--jade); }

    .search input { width: 260px; }

    /* ---------- Nút ---------- */
    .btn, button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border: 1px solid var(--line);
        border-radius: 6px;
        background: var(--surface);
        color: var(--ink);
        font: inherit;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .15s, border-color .15s, color .15s;
    }
    .btn:hover, button:hover { background: var(--jade-soft); border-color: var(--jade); }

    .primary {
        background: var(--jade);
        border-color: var(--jade);
        color: #fff;
    }
    .primary:hover { background: var(--jade-dark); border-color: var(--jade-dark); }

    /* ---------- Lưới sản phẩm ---------- */
    .products {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 24px;
    }
    .card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .thumb {
        aspect-ratio: 3 / 4;
        background: #e9eeec;
        overflow: hidden;
    }
    .thumb img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }
    .product-name {
        margin: 0;
        font-family: var(--serif);
        font-size: 22px;
        font-weight: 600;
        line-height: 1.2;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        min-height: 2.4em;
    }
    .price {
        margin: 0 0 14px;
        color: var(--jade);
        font-size: 18px;
        font-weight: 600;
    }
    .actions {
        margin-top: auto;
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 8px;
        align-items: stretch;
    }
    .actions form { display: contents; }
    .actions .btn, .actions button {
        padding: 8px 10px;
        font-size: 13px;
    }
    .delete { color: var(--danger); border-color: #efcdca; }
    .delete:hover { background: var(--danger-soft); border-color: var(--danger); }

    /* ---------- Phân trang ---------- */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin: 36px 0 12px;
    }
    .pagination a {
        min-width: 40px;
        padding: 9px 13px;
        border: 1px solid var(--line);
        border-radius: 6px;
        background: var(--surface);
        text-align: center;
        text-decoration: none;
    }
    .pagination a:hover { border-color: var(--jade); background: var(--jade-soft); }
    .pagination a.active {
        color: #fff;
        background: var(--jade);
        border-color: var(--jade);
    }
    .summary {
        text-align: center;
        color: var(--muted);
        margin: 0 0 48px;
        font-size: 14px;
    }

    .empty {
        padding: 56px 24px;
        text-align: center;
        background: var(--surface);
        border: 1px dashed #b9c5c1;
        border-radius: 8px;
        color: var(--muted);
    }
    .empty strong { display: block; color: var(--ink); font-size: 17px; margin-bottom: 4px; }

    /* ---------- Form thêm / sửa ---------- */
    .editor {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 260px;
        gap: 32px;
        padding: 32px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 10px;
        scroll-margin-top: 24px;
    }
    .editor h2 {
        margin: 0 0 4px;
        font-family: var(--serif);
        font-size: 30px;
        font-weight: 700;
    }
    .editor .hint { margin: 0 0 20px; color: var(--muted); }
    .editor label {
        display: block;
        margin: 16px 0 6px;
        font-weight: 500;
    }
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
        flex-wrap: wrap;
    }
    .preview-label { margin: 0 0 8px; font-weight: 500; }
    .preview {
        aspect-ratio: 3 / 4;
        border: 1px dashed #b9c5c1;
        border-radius: 8px;
        background: #eef2f0;
        display: grid;
        place-items: center;
        color: var(--muted);
        font-size: 14px;
        text-align: center;
        padding: 12px;
        overflow: hidden;
    }
    .preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1000px) {
        .products { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 720px) {
        .editor { grid-template-columns: 1fr; padding: 22px; }
        .preview { max-width: 260px; }
    }
    @media (max-width: 520px) {
        .container { padding: 24px 16px 48px; }
        .topbar-inner { padding: 16px; }
        h1 { font-size: 32px; }
        .products { grid-template-columns: 1fr; }
        .tools, .search { width: 100%; }
        .search input { flex: 1; width: auto; }
        .tools .primary { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        * { transition: none !important; }
    }
</style>
</head>
<body>

<div class="topbar">
    <div class="topbar-inner">
        <span class="brand">Áo dài</span>
        <span class="topbar-note">Trang quản lý sản phẩm</span>
    </div>
</div>

<div class="container">

    <div class="header">
        <div>
            <h1>Sản phẩm bán chạy</h1>
            <p>Thêm, sửa và xóa sản phẩm trong cửa hàng.</p>
        </div>

        <div class="tools">
            <!-- TÌM KIẾM -->
            <form method="get" class="search">
                <input type="text" name="search"
                       placeholder="Tìm theo tên sản phẩm"
                       aria-label="Tìm sản phẩm"
                       value="<?= e($keyword) ?>">
                <button type="submit">Tìm</button>
            </form>

            <a href="<?= e($baseUrl) ?>#form-san-pham" class="btn primary">Thêm sản phẩm</a>
        </div>
    </div>

    <!-- HIỂN THỊ SẢN PHẨM -->
    <?php if (count($showProducts) > 0): ?>
        <div class="products">
            <?php foreach ($showProducts as $item): ?>
                <div class="card">
                    <div class="thumb">
                        <img src="<?= e($item["image"]) ?>"
                             alt="<?= e($item["name"]) ?>"
                             loading="lazy">
                    </div>

                    <div class="card-body">
                        <p class="product-name"><?= e($item["name"]) ?></p>

                        <p class="price">
                            <?= number_format((int)$item["price"], 0, ",", ".") ?> ₫
                        </p>

                        <div class="actions">
                            <a class="btn"
                               href="?edit=<?= (int)$item["id"] ?>&page=<?= $currentPage ?>&search=<?= urlencode($keyword) ?>#form-san-pham">Sửa</a>

                            <a class="btn" href="<?= e($item["image"]) ?>" target="_blank" rel="noopener">Xem ảnh</a>

                            <form method="post"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$item["id"] ?>">
                                <button class="delete" type="submit">Xóa</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty">
            <strong>Không tìm thấy sản phẩm</strong>
            Thử từ khóa khác hoặc thêm sản phẩm mới ở biểu mẫu bên dưới.
        </div>
    <?php endif; ?>

    <!-- PHÂN TRANG -->
    <nav class="pagination" aria-label="Phân trang">
        <?php if ($currentPage > 1): ?>
            <a href="<?= e(pageUrl($currentPage - 1, $keyword)) ?>">« Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="<?= $i === $currentPage ? 'active' : '' ?>"
               <?= $i === $currentPage ? 'aria-current="page"' : '' ?>
               href="<?= e(pageUrl($i, $keyword)) ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= e(pageUrl($currentPage + 1, $keyword)) ?>">Sau »</a>
        <?php endif; ?>
    </nav>

    <p class="summary">
        Hiển thị <?= $totalProducts > 0 ? $start + 1 : 0 ?>
        đến <?= min($start + $perPage, $totalProducts) ?>
        trong tổng số <?= $totalProducts ?> sản phẩm
    </p>

    <!-- FORM THÊM / SỬA SẢN PHẨM -->
    <section class="editor" id="form-san-pham">
        <div>
            <h2><?= $editProduct ? "Sửa sản phẩm" : "Thêm sản phẩm mới" ?></h2>
            <p class="hint">
                <?= $editProduct
                    ? "Chỉnh thông tin rồi chọn Lưu thay đổi."
                    : "Nhập tên, giá và đường dẫn ảnh của sản phẩm." ?>
            </p>

            <form method="post">
                <input type="hidden"
                       name="action"
                       value="<?= $editProduct ? 'edit' : 'add' ?>">

                <?php if ($editProduct): ?>
                    <input type="hidden" name="id"
                           value="<?= (int)$editProduct["id"] ?>">
                <?php endif; ?>

                <label for="f-name">Tên sản phẩm</label>
                <input type="text" id="f-name" name="name" required
                       value="<?= e($editProduct["name"] ?? "") ?>"
                       placeholder="Ví dụ: Áo dài lụa thêu hoa sen">

                <label for="f-price">Giá (₫)</label>
                <input type="number" id="f-price" name="price" min="0" required
                       value="<?= e($editProduct["price"] ?? "") ?>"
                       placeholder="Ví dụ: 450000">

                <label for="f-image">Đường dẫn hình ảnh</label>
                <input type="text" id="f-image" name="image" required
                       value="<?= e($editProduct["image"] ?? "") ?>"
                       placeholder="Dán URL hình ảnh">

                <div class="form-actions">
                    <button class="primary" type="submit">
                        <?= $editProduct ? "Lưu thay đổi" : "Thêm sản phẩm" ?>
                    </button>

                    <?php if ($editProduct): ?>
                        <a class="btn" href="<?= e($baseUrl) ?>">Hủy</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- XEM TRƯỚC ẢNH -->
        <div>
            <p class="preview-label">Xem trước ảnh</p>
            <div class="preview">
                <img id="preview-img" alt="Ảnh xem trước">
                <span id="preview-text">Ảnh sẽ hiện ở đây sau khi bạn dán đường dẫn</span>
            </div>
        </div>
    </section>

</div>

<script>
    // Xem trước ảnh khi nhập đường dẫn
    (function () {
        var input = document.getElementById('f-image');
        var img = document.getElementById('preview-img');
        var text = document.getElementById('preview-text');

        function update() {
            var url = input.value.trim();
            if (!url) {
                img.style.display = 'none';
                text.style.display = '';
                text.textContent = 'Ảnh sẽ hiện ở đây sau khi bạn dán đường dẫn';
                return;
            }
            img.onload = function () {
                img.style.display = 'block';
                text.style.display = 'none';
            };
            img.onerror = function () {
                img.style.display = 'none';
                text.style.display = '';
                text.textContent = 'Không tải được ảnh. Kiểm tra lại đường dẫn.';
            };
            img.src = url;
        }

        input.addEventListener('input', update);
        update();
    })();
</script>
</body>
</html>