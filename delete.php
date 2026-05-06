<?php
include 'db_connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: display.php");
} else {
    echo "Error deleting: " . $conn->error;
}

$conn->close();
?>