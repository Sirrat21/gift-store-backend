<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$response = ["success" => false, "message" => ""];

$name = $_POST['name'] ?? '';
$price = $_POST['price'] ?? '';
$image = $_POST['image'] ?? '';
$type  = $_POST['type'] ?? '';

if (!$name || !$price || !$image || !$type) {
    $response["message"] = "Missing fields";
    echo json_encode($response);
    exit();
}

$sql = "INSERT INTO products (name, price, image, type)
        VALUES ('$name', '$price', '$image', '$type')";

if (mysqli_query($conn, $sql)) {
    $response["success"] = true;
    $response["message"] = "Product added successfully";
} else {
    $response["message"] = mysqli_error($conn);
}

echo json_encode($response);
?>