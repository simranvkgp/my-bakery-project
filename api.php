<?php
header('Content-Type: application/json');
$file = 'orders.json';
$log_file = 'whatsapp_log.txt';

if (isset($_GET['action']) && $_GET['action'] === 'get_whatsapp_log') {
    header('Content-Type: text/plain');
    if (file_exists($log_file)) {
        readfile($log_file);
    } else {
        echo 'Log file not found.';
    }
    exit; // Stop further execution
}

/**
 * Placeholder function to send a WhatsApp message.
 * You need to replace this with a real WhatsApp Business API provider (e.g., Twilio, 360dialog).
 *
 * @param string $phone The 10-digit phone number.
 * @param string $message The message to send.
 */
function sendWhatsAppMessage($phone, $message) {
    // This is a placeholder. To make it work, you need to subscribe to a WhatsApp API service.
    // Example with a hypothetical service:
    /*
    $apiKey = 'YOUR_WHATSAPP_API_KEY';
    $apiEndpoint = 'https://api.yourwhatsappprovider.com/v1/messages';
    
    // The phone number usually needs a country code. Assuming India (91).
    $recipient = '91' . $phone;

    $payload = json_encode([
        'to' => $recipient,
        'text' => ['body' => $message]
        // The payload structure depends on your provider.
    ]);

    $ch = curl_init($apiEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);

    $response = curl_exec($ch);
    curl_close($ch);
    
    // Log the response for debugging
    file_put_contents('whatsapp_log.txt', "To: $recipient, Response: $response\n", FILE_APPEND);
    */

    // For now, we just log the intended action to a file for testing.
    file_put_contents('whatsapp_log.txt', "Intended to send to $phone: \"$message\"\n", FILE_APPEND);
}


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($file)) {
        readfile($file);
    } else {
        echo '[]';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = file_get_contents('php://input');
    if ($data) {
        // Read old orders to detect a new one
        $old_orders_content = file_exists($file) ? file_get_contents($file) : '[]';
        $old_orders = json_decode($old_orders_content, true);
        $old_ids = is_array($old_orders) ? array_column($old_orders, 'id') : [];

        $decoded_data = json_decode($data);
        if (json_last_error() === JSON_ERROR_NONE) {
            $pretty_json = json_encode($decoded_data, JSON_PRETTY_PRINT);
            file_put_contents($file, $pretty_json);

            // Check if a new order was added and send WhatsApp message
            if (is_array($decoded_data) && count($decoded_data) > 0) {
                $latest_order = $decoded_data[0];
                if (isset($latest_order->id) && !in_array($latest_order->id, $old_ids)) {
                    $phone = $latest_order->customer->phone;
                    $name = $latest_order->customer->name;
                    $message = "Hello $name, thank you for your order! Your order #{$latest_order->id} has been placed successfully.";
                    sendWhatsAppMessage($phone, $message);
                }
            }

            echo json_encode(['success' => true, 'message' => 'Orders saved.']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No data received.']);
    }
}
?>
