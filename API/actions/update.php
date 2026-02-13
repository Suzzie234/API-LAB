<?php
header("Content-Type: application/json");

//database connection
include __DIR__ . "/../db.php";

// get JSON input
$data = json_decode(file_get_contents("php://input"), true);

// validating the input
if (!isset($data['id']) || !isset($data['title']) || !isset($data['status'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$id = $data['id'];
$title = $data['title'];
$status = $data['status'];

// SQL query to update the record
$sql = "UPDATE tasks SET title='$title', status='$status' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "success" => true,
        "message" => "Record updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error updating record"
    ]);
}
?>
