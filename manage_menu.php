<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>
        /* สไตล์มินิมอล คลีนๆ */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #fafafa;
            color: #333;
            margin: 40px auto;
            max-width: 900px;
            padding: 0 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            background-color: #eee;
            display: block;
        }

        .type-badge {
            background: #f0f0f0;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            color: #666;
            display: inline-block;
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

<a href="add_menu.php">เพิ่มเมนู</a>

<table border=1>
<thead>
<th>รหัสเมนู</th>
<th>ชื่อเมนู</th>
<th>ราคา</th>
<th>ภาพ</th>
<th>ประเภท</th>
<th>จัดการ</th>
</thead>

<?php
foreach($result as $menu){
?>
<tr>
<td><?= $menu["menu_id"] ?></td>
<td><?= $menu["menu_name"] ?></td>
<td><?= $menu["menu_price"] ?></td>
<td>
<img
src="<?= $menu["menu_image"] ?>"
alt=""
style="width:200px"
>
</td>
<td><?= $menu["type_id"] ?></td>
<td>
    <!--แก้ไข -->
    <a href="edit_menu.php?id=<?= $menu["menu_id"] ?>">แก้ไข</a>
    <!-- ลบ -->
    <a href="action/delete_menu.php?id=<?= $menu["menu_id"] ?>">ลบ</a>
</td>
</tr>
<?php
}
?>

</table>

</body>
</html>