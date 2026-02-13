<?php
header("Content-Type: application/json");

//database connection
include __DIR__ . "/../db.php";

// check if id is provided
if (!isset($_GET['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "No ID provided"
    ]);
    exit;
}

$id = $_GET['id'];

// SQL query to fetch the record
$sql = "SELECT * FROM tasks WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo json_encode([
        "success" => true,
        "data" => $row
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Record not found"
    ]);
}
?>
