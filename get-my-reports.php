<?php

include 'db.php';

$roll_no = $_GET['roll_no'];

$sql = "SELECT * FROM reports
        WHERE roll_no='$roll_no'
        AND status!='returned'
        ORDER BY id DESC";

$result = $conn->query($sql);

$reports = [];

while($row = $result->fetch_assoc()){

    $row["image"] = "uploads/" . $row["image"];

    $reports[] = $row;

}

echo json_encode($reports);

?>