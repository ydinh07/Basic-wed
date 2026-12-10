<?php
// Lớp cha
class Person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo(): void {
        echo " Họ tên: $this->name <br>";
        echo " Tuổi: $this->age <br>";
    }
}

// Lớp con kế thừa từ Person
class Student extends Person {
    private $studentId;

    public function __construct($name, $age, $studentId) {
        // Gọi lại constructor của lớp cha
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }

    // Ghi đè (override) phương thức showInfo()
    public function showInfo(): void {
        parent::showInfo(); // gọi lại showInfo của lớp cha
        echo " Mã sinh viên: $this->studentId <br>";
    }
}

// Demo
$student = new Student("Nguyễn Văn A", 20, "SV001");
$student->showInfo();
?>