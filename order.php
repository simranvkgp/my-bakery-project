<?php
header('Content-Type: application/json');

$json_data = file_get_contents('php://input');
$order_data = json_decode($json_data, true);

if (json_last_error() !== JSON_ERROR_NONE || !is_array($order_data)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON data']);
    exit;
}

$orders_file = 'orders.json';
$orders = [];

if (file_exists($orders_file)) {
    $orders_json = file_get_contents($orders_file);
    $orders = json_decode($orders_json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $orders = []; // Reset if JSON is corrupt
    }
}

// Add new order to the beginning of the array
array_unshift($orders, $order_data);

// Save back to file
if (file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT))) {
    echo json_encode(['status' => 'success', 'order' => $order_data]);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not save order']);
}
?>
