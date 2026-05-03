<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// READ JSON
$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$address = $data['address'] ?? '';
$cart = $data['cart'] ?? [];

if (!$name || !$phone || !$address || empty($cart)) {
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

// CALCULATE TOTAL
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

// INSERT ORDER
mysqli_query($conn, "INSERT INTO orders (name, phone, address, total)
VALUES ('$name', '$phone', '$address', '$total')");

$order_id = mysqli_insert_id($conn);

// INSERT ITEMS (IMPORTANT FIX)
foreach ($cart as $item) {

    $product_name = $item['name']; // 🔥 use name
    $price = $item['price'];
    $qty = $item['qty'];

    mysqli_query($conn, "INSERT INTO order_items (order_id, product_name, price, qty)
    VALUES ('$order_id', '$product_name', '$price', '$qty')");
}

echo json_encode(["success" => true]);
?>