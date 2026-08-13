<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มเมนู</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐานและ Flexbox Layout */
        html {
            height: 100%;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: #fafafa;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ส่วนจัดวางเนื้อหาหลักให้อยู่ตรงกลาง */
        .main-container {
            width: 100%;
            max-width: 400px;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        /* ตกแต่งปุ่มเมนูด้านบน */
        .nav-actions {
            width: 100%;
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn-add {
            text-decoration: none;
            background-color: #2c3e50;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 400;
            text-align: center;
            transition: background 0.3s ease;
            flex: 1;
        }

        .btn-add:hover {
            background-color: #1a252f;
        }

        /* ตกแต่งกล่องฟอร์มมินิมอล */
        form {
            background-color: #ffffff;
            width: 100%;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid #eaeaea;
            box-sizing: border-box;
        }

        form br {
            display: none;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.4rem;
            margin-top: 1rem;
            color: #666;
        }
        
        label:first-of-type {
            margin-top: 0;
        }

        input[type="text"], select {
            width: 100%;
            padding: 0.75rem 0.9rem;
            font-size: 0.9rem;
            font-family: 'Prompt', sans-serif;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #fafafa;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #2c3e50;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.08);
        }

        button {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 0.85rem;
            margin-top: 1.5rem;
            font-size: 0.95rem;
            font-family: 'Prompt', sans-serif;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #1a252f;
        }

        /* ตกแต่ง Footer ด้านล่างสุด */
        footer {
            width: 100%;
            padding: 20px 0;
            text-align: center;
            color: #888;
            font-size: 0.85rem;
            border-top: 1px solid #e0e0e0;
            margin-top: auto;
            background-color: #ffffff;
        }

        footer p {
            margin: 0;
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

<div class="main-container">
    <div class="nav-actions">
        <a href="manage_menu.php" class="btn-add">จัดการเมนู</a>
        <a href="index.php" class="btn-add">รายการเมนูทั้งหมด</a>
    </div>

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

        <button>บันทึก</button>

    </form>
</div>

<footer>
    <p><?php echo "SUTHA KFC"; ?></p>
</footer>

</body>
</html>