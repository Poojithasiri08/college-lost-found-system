<?php
include 'db.php';

$name = trim($_POST['name']);
$email = strtolower(trim($_POST['email']));
$phone = trim($_POST['phone']);
$password = $_POST['password'];

// Validate college email
$domain = "@gecgudlavallerumic.in";

if (!str_ends_with($email, $domain)) {
    die("Only College Email IDs are allowed.");
}

// Extract Roll Number from Email
$roll_no = strtoupper(substr($email, 0, strpos($email, "@")));

// Roll Number should be exactly 10 characters
if (strlen($roll_no) != 10) {
    die("Invalid College Email ID.");
}

// Phone validation
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    die("Phone Number must contain exactly 10 digits.");
}

// Check duplicate Email
$check = $conn->query("SELECT id FROM users WHERE email='$email'");

if ($check->num_rows > 0) {
    die("Email already registered.");
}

// Check duplicate Roll Number
$check = $conn->query("SELECT id FROM users WHERE roll_no='$roll_no'");

if ($check->num_rows > 0) {
    die("Roll Number already registered.");
}

// Encrypt Password
$password = password_hash($password, PASSWORD_DEFAULT);

// Insert User
$sql = "INSERT INTO users
(name, roll_no, email, phone, password)

VALUES

(
'$name',
'$roll_no',
'$email',
'$phone',
'$password'
)";

if ($conn->query($sql)) {

    echo "<script>
            alert('Registration Successful!');
            window.location='login.html';
          </script>";

} else {

    echo "Database Error : ".$conn->error;

}

$conn->close();
?>