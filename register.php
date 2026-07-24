<?php
include 'db.php';

$name = $_POST['name'];
$roll = $_POST['roll_no'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, roll_no, email, password)
        VALUES ('$name', '$roll', '$email', '$password')";

if ($conn->query($sql)) {
    echo "Registered Successfully";
} else {
    echo "Error: " . $conn->error;
}
?>