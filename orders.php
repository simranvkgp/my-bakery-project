<?php
header('Content-Type: application/json');
$orders_file = 'orders.json';

function get_orders() {
    global $orders_file;
    if (!file_exists($orders_file)) {
        return [];
    }
    $json = file_get_contents($orders_file);
    $orders = json_decode($json, true);
    return $orders === null ? [] : $orders;
}

function save_orders($orders) {
    global $orders_file;
    file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode(get_orders());
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['orders'])) {
        save_orders($data['orders']);
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    }
}
?>
