<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>จัดการเมนู</title>
<style>
        /* สไตล์มินิมอล คลีนๆ */
        html {
            height: 100%;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #fafafa;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 900px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
            flex: 1;
            box-sizing: border-box;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #eaeaea;
        }

        th {
            font-weight: 500;
            color: #888;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 16px;
            text-align: left;
            background-color: #fcfcfc;
            border-bottom: 1px solid #e0e0e0;
        }

        td {
            padding: 16px;
            color: #444;
            font-size: 0.95rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #fafafa;
        }

        /* ตกแต่งรูปภาพและป้ายประเภทตามคลาสที่คุณระบุ */
        .menu-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            background-color: #eee;
            display: block;
        }

        .type-badge {
            background: #f0f0f0;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #666;
            display: inline-block;
        }

        /* --- เพิ่มเติม: ตกแต่งปุ่มต่างๆ ให้ดูมินิมอล --- */
        a {
            text-decoration: none;
        }

        .btn-add {
            display: inline-block;
            background-color: #2c3e50;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-add:hover {
            background-color: #1a252f;
        }

        .btn-action {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-right: 4px;
            transition: opacity 0.3s;
        }

        .btn-action:hover {
            opacity: 0.8;
        }

        .btn-edit {
            background-color: #f39c12;
            color: #fff;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: #fff;
        }

        /* --- สไตล์ส่วน Footer ด้านล่างสุด --- */
        footer {
            margin-top: auto;
            padding: 20px 0;
            text-align: center;
            color: #888;
            font-size: 0.85rem;
            border-top: 1px solid #e0e0e0;
            background-color: #ffffff;
            width: 100%;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include "action/connect.php";

$sql = "SELECT * FROM menu";
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <div class="nav-actions">
        <a href="add_menu.php" class="btn-add">เพิ่มเมนู</a>
        <a href="index.php" class="btn-add">รายการเมนูทั้งหมด</a>
    </div>

    <table>
    <thead>
    <tr>
        <th>รหัสเมนู</th>
        <th>ชื่อเมนู</th>
        <th>ราคา</th>
        <th>ภาพ</th>
        <th>ประเภท</th>
        <th>จัดการ</th>
    </tr>
    </thead>

    <tbody>
    <?php
    foreach($result as $menu){
    ?>
    <tr>
        <td><?= $menu["menu_id"] ?></td>
        <td><?= $menu["menu_name"] ?></td>
        <td><?= number_format($menu["menu_price"]) ?> ฿</td>
        <td>
            <!-- เรียกใช้คลาส .menu-thumb -->
            <img
                src="<?= $menu["menu_image"] ?>"
                alt="<?= $menu["menu_name"] ?>"
                class="menu-thumb"
            >
        </td>
        <td>
            <!-- เรียกใช้คลาส .type-badge -->
            <span class="type-badge"><?= $menu["type_id"] ?></span>
        </td>
        <td>
            <!-- แก้ไข และ ลบ เรียกใช้คลาสปุ่ม -->
            <a href="edit_menu.php?id=<?= $menu["menu_id"] ?>" class="btn-action btn-edit">แก้ไข</a>
            <a href="action/delete_menu.php?id=<?= $menu["menu_id"] ?>" class="btn-action btn-delete" onclick="return confirm('ต้องการลบเมนูนี้ใช่หรือไม่?');">ลบ</a>
        </td>
    </tr>
    <?php
    }
    ?>
    </tbody>
    </table>
</div>

<footer>
    <p><?php echo "SUTHA KFC"; ?></p>
</footer>

</body>
</html>