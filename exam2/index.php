<?php

    require __DIR__ . DIRECTORY_SEPARATOR . "db.php";
    require __DIR__ . DIRECTORY_SEPARATOR . "functions.php";
    $pdo = db();

    $productStmt = $pdo -> query(selectAllProducts());
    $customerStmt = $pdo -> query(selectCustomerData());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam 2</title>
    <style>
        body{
            margin: auto;
            margin-top: 15px;
            background-color:lightcoral;
        }


        table,td{
            border: 3px solid black;
            margin: auto;
        }

        table{
            background-color: darkmagenta;
        }
        
        tbody{
            background-color: white;
        }

        thead{
            background-color: pink;
        }
        
    </style>
</head>
<body>
    <table>
        <thead>
            <td>Product ID</td>
            <td>Product Name</td>
            <td>Product Price</td>
        </thead>
        <tbody>
            <?php while($row = $productStmt -> fetch()): ?>
                <tr>
                    <td> <?=$row['id']?> </td>
                    <td> <?=$row['name']?> </td>
                    <td> <?=$row['price']?> </td>
                </tr>
            <?php endwhile?>
        </tbody>
    </table>
    <br>
    <table>
        <thead>
            <td>Customer Name</td>
            <td>Total Orders</td>
            <td>Total Spent</td>
        </thead>
        <tbody>
            <?php while($row = $customerStmt -> fetch()): ?>
                <tr>
                    <td> <?=$row['first_name'] . ", " . $row['last_name']?> </td>
                    <td> <?=$row['order_count']?> </td>
                    <td> <?=$row['total_spent']?> </td>
                </tr>
            <?php endwhile?>
        </tbody>
    </table>
    <?php
        include __DIR__ . DIRECTORY_SEPARATOR . "components" . DIRECTORY_SEPARATOR . "footer.php";
    ?>
</body>
</html>