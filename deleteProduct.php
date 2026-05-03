<?php
include "db.php";

header("Content-Type: application/json");

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(["success" => false, "message" => "ID missing"]);
    exit();
}

$id = intval($_POST['id']);

$sql = "DELETE FROM products WHERE id = $id";

$result = mysqli_query($conn, $sql);

if ($result) {
    echo json_encode(["success" => true, "message" => "Deleted"]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error deleting",
        "error" => mysqli_error($conn) // 🔥 IMPORTANT DEBUG
    ]);
}
?>