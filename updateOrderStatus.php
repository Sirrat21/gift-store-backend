<?php
include 'db.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$id = $_POST['id'];
$status = $_POST['status'];

$query = "UPDATE orders SET status='$status' WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo json_encode(["message" => "Order updated"]);
} else {
    echo json_encode(["message" => "Failed"]);
}
?>