<?php

include 'db.php';

$sql = "SELECT * FROM reports ORDER BY created_at DESC";

$result = $conn->query($sql);

$reports = [];

while($row = $result->fetch_assoc()){

    $row["image"] = "uploads/" . $row["image"];

    $reports[] = $row;

}

echo json_encode($reports);

?>