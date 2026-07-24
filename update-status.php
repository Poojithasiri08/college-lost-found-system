<?php
session_start();

if (!isset($_SESSION['admin'])) {
    die("Access Denied");
}

include 'db.php';

if (isset($_POST['id']) && isset($_POST['status'])) {

    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE reports SET status='$status' WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "Status Updated Successfully";
    } else {
        echo "Error Updating Status";
    }

} else {

    echo "Invalid Request";

}

$conn->close();
?>