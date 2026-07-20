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
        //แสดง error

        // Report all PHP errors
        error_reporting(E_ALL);

        // Force errors to be displayed on the screen
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        include "action/connect.php";

        //.    ดึง ทั้งหมด จากตาราง เมนู
        $sql = "SELECT * FROM menu";
        //ตัวแปร  ที่สั่งคิวรี่ทำงาน ดึงจากที่อยู่ฐานข้อมูล
        $result = mysqli_query($con, $sql);
        // ทดสอบว่าเก็บข้อมูลอะไรไว้
        //var_dump($result);
    ?>
    
    <a href="manage_menu.php">จัดการเมนู</a>

    <table>
        <thead>
            <tr>
                <th>รหัสเมนู</th>
                <th>ชื่อเมนู</th>
                <th>ราคา</th>
                <th>ภาพ</th>
                <th>ประเภท</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($result as $menu){
                    ?>
                    <tr>
                        <td><?=$menu["menu_id"]?></td>
                        <td><?=$menu["menu_name"]?></td> 
                        <td><?=$menu["menu_price"]?></td>
                        <td>
                            <img src="<?=$menu["menu_image"]?>" alt="" class="menu-thumb">                      
                        </td>
                        <td>
                            <span class="type-badge"><?=$menu["type_id"]?></span>
                        </td>
                    </tr>
                    <?php
                }
            ?>
        </tbody>
    </table>

</body>
</html>