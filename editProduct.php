<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

$response = ["success" => false, "message" => ""];

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$price = $_POST['price'] ?? '';

if (!$id || !$name || !$price) {
    $response["message"] = "Missing fields";
    echo json_encode($response);
    exit();
}

$sql = "UPDATE products 
        SET name='$name', price='$price'
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    $response["success"] = true;
    $response["message"] = "Product updated successfully";
} else {
    $response["message"] = mysqli_error($conn);
}

echo json_encode($response);
?>