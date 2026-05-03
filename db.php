<?php
$conn = mysqli_connect("localhost", "root", "", "gift_store");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>