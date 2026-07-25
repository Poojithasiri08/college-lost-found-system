<?php
session_start();
include 'db.php';

$email = strtolower(trim($_POST['email']));
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        // Store user details in Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['roll_no'] = $user['roll_no'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];

        // Redirect to My Reports
        header("Location: my-reports.php");
        exit();

    } else {

        echo "<script>
                alert('Wrong Password');
                window.location='login.html';
              </script>";

    }

} else {

    echo "<script>
            alert('User not found');
            window.location='login.html';
          </script>";

}

$conn->close();
?>