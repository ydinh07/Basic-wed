<?php
class student{
public function __construct(){
    public $id;
    public $name;
    public $age;
}
}
$student = new student( "sv01", "Nguyễn Văn A", 20 );
echo "Mã sinh viên: " . $student->id . "<br>";
echo "Tên sinh viên: " . $student->name . "<br>";
echo "Tuổi sinh viên: " . $student->age . "<br>";
