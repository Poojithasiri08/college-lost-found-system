<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins
        WHERE username='$username'
        AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $_SESSION['admin'] = $username;

    header("Location: admin.php");
    exit();

}else{

    echo "<script>
    alert('Invalid Username or Password');
    window.location='admin-login.html';
    </script>";

}

$conn->close();
?>