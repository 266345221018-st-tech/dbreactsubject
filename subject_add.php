<?php include('connect.php'); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มรายวิชาที่เปิดสอน</title>
    <style>
        /* จัดหน้าฟอร์มให้เป็นกล่องสีขาวครอบไว้ตามภาพในใบงาน */
        .form-box { width: 500px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn-save { background-color: #4fc3f7; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; } /* ปุ่มสีฟ้า SAVE [cite: 25] */
    </style>
</head>
<body>

<div class="form-box">
    [cite_start]<h3>เพิ่มรายวิชาที่เปิดสอน</h3> [cite: 17]
    
    <form action="subject_insert.php" method="POST">
        <div class="form-group">
            [cite_start]<label>รหัสวิชา</label> [cite: 18]
            <input type="text" name="subj_ID" required>
        </div>
        <div class="form-group">
            [cite_start]<label>ชื่อวิชา (ภาษาไทย)</label> [cite: 19]
            <input type="text" name="subj_nameTH" required>
        </div>
        <div class="form-group">
            [cite_start]<label>ชื่อวิชา (ภาษาอังกฤษ)</label> [cite: 20]
            <input type="text" name="subj_nameENG" required>
        </div>
        <div class="form-group">
            [cite_start]<label>หน่วยกิต</label> [cite: 21]
            <input type="text" name="credit" required>
        </div>
        <div class="form-group">
            [cite_start]<label>คำอธิบายรายวิชา</label> [cite: 22]
            <textarea name="description" rows="4"></textarea>
        </div>
        <div class="form-group">
            [cite_start]<label>กลุ่มวิชา</label> [cite: 23]
            <select name="subj_typeid">
                <?php
                [cite_start]$get_types = $conn->query("SELECT * FROM tbsubject_type"); [cite: 29]
                while($type = $get_types->fetch()) {
                    echo "<option value='".$type['subj_typeid']."'>".$type['subj_typename']."</option>"; [cite: 31, 33]
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn-save">SAVE</button> [cite: 25]
    </form>
</div>

</body>
</html>