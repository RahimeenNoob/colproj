<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $supplier_name = $_POST['supplier_name'];

    try {
        $sql = "INSERT INTO inventory (item_name, quantity, supplier_name) 
                VALUES (:item_name, :quantity, :supplier_name)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':item_name', $item_name);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':supplier_name', $supplier_name);

        $stmt->execute();

        // Redirect back to home after success
        header("Location: index.html?success=1");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>