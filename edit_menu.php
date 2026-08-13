<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
          <style>
        :root {
            --bg-color: #f7f7f8;
            --card-bg: #ffffff;
            --text-main: #333333;
            --text-muted: #777777;
            --border-color: #e5e5e5;
            --btn-bg: #222222;
            --btn-hover: #444444;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: var(--card-bg);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 500;
            color: var(--text-main);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: var(--text-muted);
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Prompt', sans-serif;
            font-size: 15px;
            color: var(--text-main);
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s ease;
            background-color: #fafafa;
        }

        input[type="text"]:focus,
        select:focus {
            border-color: #aaaaaa;
            background-color: #ffffff;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--btn-bg);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Prompt', sans-serif;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: var(--btn-hover);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--text-main);
        }
    </style
</head>
<body>

    <?php
        //แสดง error

        // Report all PHP errors
        error_reporting(E_ALL);

        // Force errors to be displayed on the screen
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        $id = $_GET['id'];
        include "action/connect.php";
        // ดึงทั้งหมดจากตาราง menu โดยเอาแค่ menu_id
        $sql ="SELECT * FROM menu WHERE menu_id = '$id' ";

        $result = mysqli_query($con, $sql);

        $menu =mysqli_fetch_assoc($result);

        //var_dump($menu);
    ?>

    <form action="action/update_menu.php" method="post">
        
        <label for="">รหัสเมนู</label>
        <input type="text" name="menu_id" value="<?= $menu['menu_id'] ?>"> <br>

        <label for="">ชื่อเมนู</label>
        <input type="text" name="menu_name" value="<?= $menu['menu_name'] ?>"> <br>

        <label for="">ราคา</label>
        <input type="text" name="menu_price" value="<?= $menu['menu_price'] ?>"> <br>

        <label for="">ภาพ</label>
        <input type="text" name="menu_image" value="<?= $menu['menu_image'] ?>"> <br>


        <?php 
            include "action/connect.php";

            $sql ="SELECT * FROM menu_types";

            $result = mysqli_query($con, $sql);
        ?>
        <label for="">ประเภทข้อมูล</label>
        <select name="type_id">
            <?php 
                foreach($result as $type){
                    ?>
                        <option value="<?= $type["type_id"] ?>"
                        <?=$type["type_id"] == $menu["type_id"] ? "selected" : ''?>
                        >
                            
                        <?= $type["type_name"] ?> </option>
                    <?php
                }
            
            ?>
        </select>

        <br>

        <button>บันทึก</button>

    </form>

    <!-- เพิ่ม Footer แสดงผลด้วย PHP -->
    <footer>
        <p><?php echo "SUTHA KFC"; ?></p>
    </footer>
</body>
</html>