<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory List</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff7f0; padding: 50px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border: 1px solid #ddd; text-align: left; }
        th { background: #6b3e26; color: white; }
    </style>
</head>
<body>
    <h2>Current Bakery Stock</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Supplier</th>
            <th>Date Added</th>
        </tr>
        <?php
        $stmt = $conn->query("SELECT * FROM inventory ORDER BY created_at DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['item_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['supplier_name']}</td>
                    <td>{$row['created_at']}</td>
                  </tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.html">Back to Add Item</a>
</body>
</html>