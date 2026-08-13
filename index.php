<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเมนูอาหาร</title>
    
    <!-- นำเข้าฟอนต์ Kanit จาก Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐานให้ Footer อยู่ล่างสุดเสมอ (Sticky Footer) */
        html {
            height: 100%;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* กล่องคุมเนื้อหาให้อยู่ตรงกลาง */
        .container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            padding: 40px 20px;
            flex: 1; /* ขยายเนื้อหาเพื่อดัน Footer ลงด้านล่าง */
        }

        /* ส่วนหัวเรื่องและปุ่ม */
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .header-box h1 {
            font-size: 1.5rem;
            font-weight: 500;
            color: #2c2c2c;
        }

        /* ปุ่มจัดการเมนู */
        .btn-manage {
            display: inline-block;
            background-color: #222;
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 400;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn-manage:hover {
            background-color: #444;
        }

        /* กล่องครอบตาราง */
        .table-wrapper {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #eaeaea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            font-weight: 500;
            color: #888;
            font-size: 0.85rem;
            padding: 18px 24px;
            border-bottom: 1px solid #f0f0f0;
            background-color: #fff;
        }

        td {
            padding: 16px 24px;
            color: #444;
            font-size: 0.95rem;
            font-weight: 300;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fafbfc;
        }

        /* ตกแต่งรูปภาพ */
        .menu-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            background-color: #eee;
            display: block;
        }

        /* ตกแต่งป้ายประเภท */
        .type-badge {
            background: #f0f0f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #555;
            display: inline-block;
        }

        /* ตกแต่ง Footer ด้านล่างสุด */
        footer {
            width: 100%;
            padding: 20px 0;
            text-align: center;
            color: #888;
            font-size: 0.85rem;
            border-top: 1px solid #e0e0e0;
            background-color: #ffffff;
            margin-top: auto;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    
    <?php
        // Report all PHP errors
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        
        include "action/connect.php";

        // ดึงทั้งหมดจากตารางเมนู
        $sql = "SELECT * FROM menu";
        $result = mysqli_query($con, $sql);
    ?>
    
    <div class="container">
        <!-- ส่วนหัวตาราง -->
        <div class="header-box">
            <h1>รายการเมนูทั้งหมด</h1>
            <a href="manage_menu.php" class="btn-manage">+ จัดการเมนู</a>
        </div>

        <!-- ส่วนตาราง -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>รหัส</th>
                        <th>ชื่อเมนู</th>
                        <th>ราคา (บาท)</th>
                        <th>ภาพประกอบ</th>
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
                                    <!-- ใส่ภาพ หากไม่มีไฟล์จะแสดงสีเทาจางๆ แทน -->
                                    <img src="<?=$menu["menu_image"]?>" alt="<?=$menu["menu_name"]?>" class="menu-thumb" onerror="this.src='https://via.placeholder.com/60?text=No+Image'">                      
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
        </div>
    </div>

    <!-- ส่วนแสดง Footer -->
    <footer>
        <p><?php echo "SUTHA KFC"; ?></p>
    </footer>

</body>
</html>