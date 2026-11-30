<?php
$errors = [];
$hk1 = $hk2 = '';
$year = 'Năm 1';
$average = '';
$years = ['Năm 1', 'Năm 2', 'Năm 3', 'Năm 4'];

// Kiểm tra điểm: không trống, là số, từ 0 đến 10
function validateScore($value, $label) {
    if ($value === '')       return "$label không được để trống.";
    if (!is_numeric($value)) return "$label phải là số.";
    if ($value < 0)          return "$label phải lớn hơn hoặc bằng 0.";
    if ($value > 10)         return "$label phải nhỏ hơn hoặc bằng 10.";
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hk1  = trim($_POST['hk1'] ?? '');
    $hk2  = trim($_POST['hk2'] ?? '');
    $year = $_POST['year'] ?? '';

    if ($e = validateScore($hk1, 'HK1')) $errors['hk1'] = $e;
    if ($e = validateScore($hk2, 'HK2')) $errors['hk2'] = $e;
    if (!in_array($year, $years, true))  $errors['year'] = 'Năm học không hợp lệ.';

    if (empty($errors)) {
        $average = round(($hk1 + $hk2) / 2, 2);
    }
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bảng Điểm Học Sinh</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: #e6e8eb;
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
        }
        .card {
            width: 100%;
            max-width: 440px;
            padding: 28px 32px 32px;
            background: #f6f6f6;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
        }
        h1 {
            margin: 0 0 26px;
            text-align: center;
            font-size: 1.7rem;
            color: #d91c1c;
        }
        .row {
            display: grid;
            grid-template-columns: 130px 1fr;
            align-items: center;
            column-gap: 12px;
            margin-bottom: 18px;
        }
        .row label { font-weight: bold; }
        input, select {
            width: 100%;
            padding: 10px 12px;
            font: inherit;
            background: #fff;
            border: 1px solid #cfd3d8;
            border-radius: 6px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #d91c1c;
            box-shadow: 0 0 0 3px rgba(217, 28, 28, .18);
        }
        input[readonly] { background: #dfe3e8; font-weight: bold; color: #d91c1c; }
        .invalid { border-color: #d91c1c; }
        .error { grid-column: 2; margin-top: 5px; color: #d91c1c; font-size: 13px; }
        button {
            display: block;
            margin: 26px auto 0;
            padding: 11px 30px;
            font: inherit;
            color: #fff;
            background: #ff1a1a;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #d91c1c; }
        button:focus-visible { outline: 3px solid rgba(217, 28, 28, .35); outline-offset: 2px; }

        @media (max-width: 400px) {
            .row { grid-template-columns: 1fr; row-gap: 6px; }
            .error { grid-column: 1; }
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Bảng Điểm Học Sinh</h1>

    <form method="post" action="">
        <div class="row">
            <label for="hk1">HK1:</label>
            <input type="number" id="hk1" name="hk1" min="0" max="10" step="any" required
                   class="<?= isset($errors['hk1']) ? 'invalid' : '' ?>" value="<?= h($hk1) ?>">
            <?php if (isset($errors['hk1'])): ?><div class="error"><?= h($errors['hk1']) ?></div><?php endif; ?>
        </div>

        <div class="row">
            <label for="hk2">HK2:</label>
            <input type="number" id="hk2" name="hk2" min="0" max="10" step="any" required
                   class="<?= isset($errors['hk2']) ? 'invalid' : '' ?>" value="<?= h($hk2) ?>">
            <?php if (isset($errors['hk2'])): ?><div class="error"><?= h($errors['hk2']) ?></div><?php endif; ?>
        </div>

        <div class="row">
            <label for="year">Year:</label>
            <select id="year" name="year">
                <?php foreach ($years as $y): ?>
                    <option value="<?= h($y) ?>" <?= $y === $year ? 'selected' : '' ?>><?= h($y) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['year'])): ?><div class="error"><?= h($errors['year']) ?></div><?php endif; ?>
        </div>

        <div class="row">
            <label for="avg">Điểm trung bình:</label>
            <input type="text" id="avg" readonly value="<?= h($average) ?>">
        </div>

        <button type="submit">Tính Điểm</button>
    </form>
</div>
</body>
</html>
