<?php
include 'db.php';

$sql = "SELECT * FROM reports ORDER BY created_at DESC";

$result = $conn->query($sql);

$reports = array();

while ($row = $result->fetch_assoc()) {
    $reports[] = $row;
}

header('Content-Type: application/json');
echo json_encode($reports);

$conn->close();
?>