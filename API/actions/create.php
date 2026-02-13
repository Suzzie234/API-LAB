<?php
header("Content-Type: application/json");

//database connection
include __DIR__ . "/../db.php";

// get POST data
$data = json_decode(file_get_contents("php://input"), true);

// validating the input
if (!isset($data['title']) || !isset($data['status'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$title = $data['title'];
$status = $data['status'];

// SQL query to insert the record
$sql = "INSERT INTO tasks (title, status) VALUES ('$title', '$status')";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "success" => true,
        "message" => "Record created successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error creating record"
    ]);
}
?>
