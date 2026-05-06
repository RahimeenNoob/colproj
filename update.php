<?php
include 'db_connect.php';

$id = $_GET['id'];

// Fetch existing data
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])) {

    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $email = $_POST['email'];

    $sql = "UPDATE students 
            SET name='$name', age='$age', email='$email' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: display.php");
    } else {
        echo "Error updating: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Update Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
    <button name="update">Update</button>
</form>

</body>
</html>