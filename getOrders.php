<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Get orders
$orderQuery = "SELECT * FROM orders ORDER BY id DESC";
$orderResult = mysqli_query($conn, $orderQuery);

$orders = [];

while ($order = mysqli_fetch_assoc($orderResult)) {

    $orderId = $order['id'];

    $itemQuery = "SELECT product_name, price, qty FROM order_items WHERE order_id = $orderId";
    $itemResult = mysqli_query($conn, $itemQuery);

    $items = [];

    while ($item = mysqli_fetch_assoc($itemResult)) {
        $items[] = $item;
    }

    $order['items'] = $items;
    $orders[] = $order;
}

echo json_encode($orders);
?>