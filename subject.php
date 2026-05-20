<?php 
// 1. นำไฟล์เชื่อมต่อฐานข้อมูลมาใช้
include('connect.php'); 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายวิชาที่เปิดสอน</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; }
        .navbar { background-color: #6f42c1; padding: 10px; color: white; } /* เมนูสีม่วงตามภาพ  */
        .container { padding: 20px; }
        .btn-add { background-color: #ffc107; padding: 10px; text-decoration: none; color: black; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e9ecef; }
        .btn-edit { background-color: #17a2b8; color: white; padding: 5px 10px; text-decoration: none; }
        .btn-delete { background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; }
    </style>
</head>
<body>

<div class="navbar">
    <span>HOME | NEWS | SUBJECT | SUBJECT TYPE | USER</span>
</div>

<div class="container">
    [cite_start]<h2>รายวิชาที่เปิดสอน</h2> [cite: 13]
    [cite_start]<a href="subject_add.php" class="btn-add">+ เพิ่มรายวิชา</a> [cite: 14]
    
    <table>
        <thead>
            <tr>
                [cite_start]<th>รหัสวิชา</th> [cite: 15]
                [cite_start]<th>ชื่อวิชาและคำอธิบายรายวิชา</th> [cite: 15]
                [cite_start]<th>หน่วยกิต</th> [cite: 15]
                [cite_start]<th>แก้ไข/ลบ</th> [cite: 15]
            </tr>
        </thead>
        <tbody>
            <?php
            [cite_start]// 2. เขียน SQL query ดึงข้อมูลจากตาราง tbsubject [cite: 4]
            [cite_start]// ทำการ INNER JOIN กับตารางประเภทวิชาเพื่อเอาชื่อกลุ่มวิชามาแสดง [cite: 15, 29]
            $stmt = $conn->prepare("SELECT tbsubject.*, tbsubject_type.subj_typename 
                                    FROM tbsubject 
                                    [cite_start]LEFT JOIN tbsubject_type ON tbsubject.subj_typeid = tbsubject_type.subj_typeid"); [cite: 5, 31]
            $stmt->execute();
            
            // 3. ใช้ Loop วนลูปเพื่อนำข้อมูลมาแสดงในแต่ละแถวของตาราง
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['subj_ID'] . "</td>"; [cite: 5]
                echo "<td>
                        <strong>" . $row['subj_nameTH'] . "</strong><br>
                        <small>" . $row['subj_nameENG'] . "</small><br>
                        <span style='color:gray;'>" . $row['description'] . "</span><br>
                        <span class='badge'>" . $row['subj_typename'] . "</span>
                      </td>"; [cite: 5]
                echo "<td>" . $row['credit'] . "</td>"; [cite: 5]
                echo "<td>
                        <a href='#' class='btn-edit'>แก้ไข</a> 
                        <a href='#' class='btn-delete'>ลบ</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>