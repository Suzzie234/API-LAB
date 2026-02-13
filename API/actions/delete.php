<?php
header("Content-Type: application/json");

//database connection
include __DIR__ . "/../db.php";

// get JSON input
$data = json_decode(file_get_contents("php://input"), true);

// checking if id is provided
if (!isset($data['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing ID"
    ]);
    exit;
}

$id = $data['id'];

// SQL query to delete the record
$sql = "DELETE FROM tasks WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "success" => true,
        "message" => "Record deleted successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error deleting record"
    ]);
}
?>
