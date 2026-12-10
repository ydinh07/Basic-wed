<?php
interface ThongBao
{
    public function gui($nguoiNhan, $noiDung);
}

class Email implements ThongBao
{
    public function gui($nguoiNhan, $noiDung)
    {
        return "Bạn nhận được thông báo từ Email gửi đến: " . $nguoiNhan;
    }
}

class SMS implements ThongBao
{
    public function gui($nguoiNhan, $noiDung)
    {
        return "Bạn nhận được thông báo từ SMS gửi đến: " . $nguoiNhan;
    }
}

$nguoiNhan = isset($_POST["recipient"]) ? trim($_POST["recipient"]) : "";
$noiDung = isset($_POST["msg"]) ? trim($_POST["msg"]) : "";
$thanhCong = false;

if ($nguoiNhan == "" || $noiDung == "") {
    $ketQua = "Vui lòng nhập email/số điện thoại và nội dung thông báo.";
} elseif (strpos($nguoiNhan, "@") !== false) {
    if (!filter_var($nguoiNhan, FILTER_VALIDATE_EMAIL)) {
        $ketQua = "Địa chỉ email không hợp lệ.";
    } else {
        $thongBao = new Email();
        $ketQua = $thongBao->gui($nguoiNhan, $noiDung);
        $thanhCong = true;
    }
} else {
    $thongBao = new SMS();
    $ketQua = $thongBao->gui($nguoiNhan, $noiDung);
    $thanhCong = true;
}

include "Ketqua.php";
?>
