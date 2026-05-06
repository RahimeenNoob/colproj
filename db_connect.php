<?php
$host = "localhost";
$user = "root"; // Default XAMPP/WAMP user
$pass = "";     // Default password is empty
$dbname = "bakery_inventory";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>