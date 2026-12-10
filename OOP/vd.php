<?php
class Xe{
public $mau;
public $tocdo;
function chay(){
    echo "Xe đang chạy với tốc độ $this->tocdo km/h" . "<br>";
} 
}
$xe1 = new Xe();
$xe1->mau = "Đỏ";
$xe1->tocdo = 50;
$xe1->chay();
$xe2 = new Xe();
$xe2->mau = "Xanh";
$xe2->tocdo = 60;
echo"xe co mau $xe2->mau va toc do $xe2->tocdo km/h" . "<br>";
?>