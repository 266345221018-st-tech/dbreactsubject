<?php
$servername = "localhost";
$username = "root";       // user ปกติของ XAMPP
$password = "";           // password ปกปกติของ XAMPP (ถ้าไม่ได้ตั้งให้ปล่อยว่าง)
$dbname = "dbreactsubject"; // ชื่อฐานข้อมูลตามใบงานที่ 8 

// สร้างการเชื่อมต่อด้วย PDO (ปลอดภัยและเป็นที่นิยม)
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // ตั้งค่าให้แสดงข้อผิดพลาดถ้าเชื่อมต่อล้มเหลว
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage();
}
?>