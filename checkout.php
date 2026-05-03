<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$address = $data['address'] ?? '';
$cart = $data['cart'] ?? [];

if (!$name || !$phone || empty($cart)) {
    echo json_encode(["error" => "Missing data"]);
    exit;
}

// Escape inputs (IMPORTANT)
$name = mysqli_real_escape_string($conn, $name);
$phone = mysqli_real_escape_string($conn, $phone);
$address = mysqli_real_escape_string($conn, $address);

// 1. Insert order
$orderQuery = "INSERT INTO orders (name, phone, address) 
               VALUES ('$name', '$phone', '$address')";

if (!mysqli_query($conn, $orderQuery)) {
    echo json_encode(["error" => "Order insert failed", "details" => mysqli_error($conn)]);
    exit;
}

$orderId = mysqli_insert_id($conn);

// 2. Insert order items
foreach ($cart as $item) {

    $product = mysqli_real_escape_string($conn, $item['name']);
    $price = (int)$item['price'];
    $qty = (int)$item['qty'];

    $itemQuery = "INSERT INTO order_items (order_id, product_name, price, qty)
                  VALUES ('$orderId', '$product', '$price', '$qty')";

    if (!mysqli_query($conn, $itemQuery)) {
        echo json_encode([
            "error" => "Item insert failed",
            "details" => mysqli_error($conn)
        ]);
        exit;
    }
}

// Success response
echo json_encode([
    "success" => true,
    "order_id" => $orderId
]);
?>