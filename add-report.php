<?php
session_start();
include 'db.php';

// Get form data
$type = $_POST['type'];
$item_name = $_POST['item_name'];
$description = $_POST['description'];
$location = $_POST['location'];
$date = $_POST['date'];
$time = $_POST['time'];

$name = $_SESSION['name'];
$roll_no = $_SESSION['roll_no'];
$phone = $_SESSION['phone'];
$extra_details = $_POST['extra_details'];

// Upload image
$image = "";

if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

    $image = time() . "_" . basename($_FILES["image"]["name"]);

    move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        "uploads/" . $image
    );
}

// Default status
$status = ($type == "lost") ? "lost" : "found";

// Insert into database
$sql = "INSERT INTO reports
(name, roll_no, phone, type, item_name, description, location, date, time, image, extra_details, status)

VALUES

('$name',
'$roll_no',
'$phone',
'$type',
'$item_name',
'$description',
'$location',
'$date',
'$time',
'$image',
'$extra_details',
'$status')";

if($conn->query($sql)){

    if($type=="lost"){
        header("Location: success.html");
    }else{
        header("Location: found-success.html");
    }

}else{

    echo "Database Error : " . $conn->error;

}

$conn->close();

?>