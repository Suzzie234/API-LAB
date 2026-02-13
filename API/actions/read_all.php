<?php

//database connection
include __DIR__ . "/../db.php";

// SQL query to fetch all records
$sql = "SELECT id, title, status FROM tasks";
$result = $conn->query($sql);

$tasks = [];

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $tasks
]);
?>
