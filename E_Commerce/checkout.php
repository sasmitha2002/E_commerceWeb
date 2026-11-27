<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "LOGIN_REQUIRED";
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    echo "DB_ERROR";
    exit();
}

$user_id = $_SESSION['user_id'];

// Get JSON cart data
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || count($data) == 0) {
    echo "EMPTY_CART";
    exit();
}

$total = 0;
$items = [];

foreach ($data as $item) {
    $qty = (int)$item['qty'];
    $price = (float)$item['price'];

    $total += $price * $qty;
    $items[] = $item['name'] . " x " . $qty;
}

$order_items = implode(", ", $items);

// INSERT ORDER
$sql = "INSERT INTO orders (user_id, order_items, total_price)
        VALUES ('$user_id', '$order_items', '$total')";

if ($conn->query($sql)) {
    echo "SUCCESS";
} else {
    echo "INSERT_FAILED";
}

$conn->close();
?>
