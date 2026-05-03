<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$phone = $data['phone'];
$address = $data['address'];
$total = $data['total'];
$items = $data['items'];

// insert order
mysqli_query($conn, "INSERT INTO orders (name, phone, address, total) 
VALUES ('$name', '$phone', '$address', '$total')");

$orderId = mysqli_insert_id($conn);

// insert items
foreach ($items as $item) {
    $product = $item['product_name'];
    $price = $item['price'];
    $qty = $item['qty'];

    mysqli_query($conn, "INSERT INTO order_items (order_id, product_name, price, qty)
    VALUES ($orderId, '$product', '$price', '$qty')");
}

echo json_encode(["message" => "Order placed"]);
?>