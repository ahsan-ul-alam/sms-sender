<?php

header('Content-Type: application/json');

function sms_send($numbers, $message) {
    // IMPORTANT: Replace with your actual API Key and Sender ID
    $url = "http://bulksmsbd.net/api/smsapi";
    $api_key = "your_api_key"; // <-- REPLACE WITH YOUR API KEY
    $senderid = "your_sender_id"; // <-- REPLACE WITH YOUR SENDER ID
 
    $data = [
        "api_key" => $api_key,
        "senderid" => $senderid,
        "number" => $numbers,
        "message" => $message
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Consider verifying SSL in production
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return json_encode(['success' => false, 'error' => 'cURL error: ' . $error_msg]);
    }

    curl_close($ch);
    return $response; // This will be the raw response from the SMS API
}

$response_data = ['success' => false, 'error' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['numbers']) && isset($_POST['message'])) {
        $numbers = $_POST['numbers'];
        $message = $_POST['message'];

        if (!empty($numbers) && !empty($message)) {
            $api_raw_response = sms_send($numbers, $message);
            $api_response_decoded = json_decode($api_raw_response, true);

            // Assuming the bulk SMS API returns a 'status' or similar key for success
            // You might need to inspect the actual API response structure to parse it correctly
            // For now, a simple check if decoding was successful and it contains some positive indicator
            if (json_last_error() === JSON_ERROR_NONE && isset($api_response_decoded['status']) && $api_response_decoded['status'] == 'SUCCESS') {
                $response_data = ['success' => true, 'apiResponse' => $api_raw_response];
            } else {
                $response_data = ['success' => false, 'error' => 'SMS API responded with an error or unexpected format.', 'apiResponse' => $api_raw_response];
            }
        } else {
            $response_data = ['success' => false, 'error' => 'Numbers and message cannot be empty.'];
        }
    } else {
        $response_data = ['success' => false, 'error' => 'Missing numbers or message in POST data.'];
    }
}

echo json_encode($response_data);

?>
