<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มเมนู</title>
    
   <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐาน */
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f7f9fc;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* ตกแต่งกล่องฟอร์ม */
        form {
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        /* ซ่อนแท็ก br เพื่อให้ CSS จัดการช่องว่างแทน */
        form br {
            display: none;
        }

        /* ตกแต่ง Label */
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            margin-top: 1.2rem;
            color: #555;
        }
        
        label:first-of-type {
            margin-top: 0;
        }

        /* ตกแต่งช่อง Input และ Select */
        input[type="text"], select {
            width: 100%;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-family: 'Prompt', sans-serif;
            border: 1.5px solid #e1e5eb;
            border-radius: 8px;
            box-sizing: border-box;
            background-color: #fafbfe;
            transition: all 0.3s ease;
        }

        /* เมื่อคลิกที่ช่อง Input */
        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #a0aabf;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(160, 170, 191, 0.15);
        }

        /* ตกแต่งปุ่ม */
        button {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 0.9rem;
            margin-top: 2rem;
            font-size: 1rem;
            font-family: 'Prompt', sans-serif;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #1a252f;
        }
    </style>
</head>
<body>

<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
ini_set('display_startup_errors',1);

include "action/connect.php";

$sql = "SELECT * FROM menu_types";
$result = mysqli_query($con,$sql);
?>

<form action="action/insert_menu.php" method="post">

<label>รหัสเมนู</label>
<input type="text" name="menu_id"><br>

<label>ชื่อเมนู</label>
<input type="text" name="menu_name"><br>

<label>ราคา</label>
<input type="text" name="menu_price"><br>

<label>ภาพ</label>
<input type="text" name="menu_image"><br>

<label>ประเภท</label>
<select name="type_id">

<?php
foreach($result as $type){
?>

<option value="<?= $type["type_id"] ?>">
<?= $type["type_name"] ?>
</option>

<?php
}
?>

</select>

<br><br>

<button>บันทึก</button>

</form>

<br>
</body>
</html>