<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Include database connection
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Validate and sanitize input - using 'level' as the distance measurement
if (!isset($_GET['level'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Bin level (distance) parameter is required'
    ]);
    exit;
}

// Sanitize and validate the bin distance/level
$bin_distance = filter_var($_GET['level'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$bin_distance = floatval($bin_distance);

// Validate the distance range (adjust according to your sensor specifications)
// Typically, distance sensors might return values in cm or percentage
if ($bin_distance < 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid bin distance value: cannot be negative'
    ]);
    exit;
}

// You can set these dynamically or keep them static based on your requirements
$bin_category = "plastic";
$bin_id = 3;

try {
    $stmt = $conn->prepare("
        INSERT INTO `bin_status` 
        (`bin_category`, `bin_id`, `bin_distance`, `date_fetch`, `user_id_of_user`) 
        VALUES (?, ?, ?, NOW(), ?)
    ");

    $stmt->bind_param("sidi", $bin_category, $bin_id, $bin_distance, $user_id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Bin distance/level saved successfully',
            'insert_id' => $stmt->insert_id,
            'data' => [
                'bin_category' => $bin_category,
                'bin_id' => $bin_id,
                'bin_distance' => $bin_distance,
                'user_id' => $user_id,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    } else {
        throw new Exception($stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save bin distance: ' . $e->getMessage()
    ]);
}

$conn->close();
?>