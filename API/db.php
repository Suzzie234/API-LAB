<?php
header("Content-Type: application/json");

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "api");

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "error" => "Database connection failed"
    ]);
    exit;
}
?>
