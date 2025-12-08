<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Include database connection
include 'db_connect.php';

// Function to get total points
function getTotalPoints($conn, $user_id) {
    $qry = $conn->query("SELECT SUM(points) as total FROM user_points WHERE user_id = $user_id");
    $row = $qry->fetch_assoc();
    return $row['total'] ?? 0;
}

// Function to get total kg
function getTotalKg($conn, $user_id) {
    $qry = $conn->query("SELECT SUM(item_count) as total FROM user_points WHERE user_id = $user_id");
    $row = $qry->fetch_assoc();
    return $row['total'] ?? 0;
}

// Function to calculate points based on bin category
function calculatePoints($conn, $item_count, $bin_category) {
    $points = 0;
    $qry = $conn->prepare("SELECT points_equivalent FROM price_equivalent_setup WHERE waste_category = ? LIMIT 1");
    $qry->bind_param("s", $bin_category);
    $qry->execute();
    $result = $qry->get_result();
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $points = $item_count * $row['points_equivalent'];
    }
    $qry->close();
    return $points;
}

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

// Validate the distance range
if ($bin_distance < 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid bin distance value: cannot be negative'
    ]);
    exit;
}

try {
    // Check if session is set (user is logged in)
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        // Session is set - automatically use plastic bin (id = 3)
        $bin_category = "plastic";
        $bin_id = 3;
        $item_count = $bin_distance; // Assuming distance directly relates to item count
        
        // Calculate points using dynamic price equivalents
        $points = calculatePoints($conn, $item_count, $bin_category);
        
        // Start transaction to ensure both inserts succeed
        $conn->begin_transaction();
        
        // Insert into bin_status table
        $stmt1 = $conn->prepare("
            INSERT INTO `bin_status` 
            (`bin_category`, `bin_id`, `bin_distance`, `date_fetch`, `user_id_of_user`) 
            VALUES (?, ?, ?, NOW(), ?)
        ");
        $stmt1->bind_param("sidi", $bin_category, $bin_id, $bin_distance, $user_id);
        $stmt1->execute();
        $bin_status_id = $stmt1->insert_id;
        
        // Insert into user_points table
        $stmt2 = $conn->prepare("
            INSERT INTO user_points (user_id, item_count, points, date_added, bin_category) 
            VALUES (?, ?, ?, NOW(), ?)
        ");
        $stmt2->bind_param("idds", $user_id, $item_count, $points, $bin_category);
        $stmt2->execute();
        $user_points_id = $stmt2->insert_id;
        
        // Commit transaction
        $conn->commit();
        
        // Get totals for response
        $total_points = getTotalPoints($conn, $user_id);
        $total_item_count = getTotalKg($conn, $user_id);
        
        echo json_encode([
            'success' => true,
            'message' => 'Bin data saved and points calculated successfully',
            'data' => [
                'bin_category' => $bin_category,
                'bin_id' => $bin_id,
                'bin_distance' => $bin_distance,
                'user_id' => $user_id,
                'item_count' => $item_count,
                'points_earned' => $points,
                'total_points' => $total_points,
                'total_item_count' => $total_item_count,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
        
        $stmt1->close();
        $stmt2->close();
        
    } else {
        // Session is NOT set - check for metal or non-metal bins
        
        // These would typically come from the request or sensor identification
        // For this example, we'll assume we get bin type from request parameter
        $bin_type = isset($_GET['bin_type']) ? $_GET['bin_type'] : '';
        
        if ($bin_type === 'metal') {
            $bin_category = "metal";
            $bin_id = 1;
        } elseif ($bin_type === 'non-metal') {
            $bin_category = "non-metal";
            $bin_id = 2;
        } elseif ($bin_type === 'plastic') {
            $bin_category = "plastic";
            $bin_id = 3;
        }
        else {
            echo json_encode([
                'success' => false,
                'message' => 'Bin type required when not logged in. Use bin_type=metal or bin_type=non-metal'
            ]);
            exit;
        }
        
        // Insert into bin_status without user_id (since user is not logged in)
        $stmt = $conn->prepare("
            INSERT INTO `bin_status` 
            (`bin_category`, `bin_id`, `bin_distance`, `date_fetch`) 
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->bind_param("sid", $bin_category, $bin_id, $bin_distance);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Bin distance/level saved successfully (no user session)',
                'data' => [
                    'bin_category' => $bin_category,
                    'bin_id' => $bin_id,
                    'bin_distance' => $bin_distance,
                    'user_id' => null,
                    'timestamp' => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            throw new Exception($stmt->error);
        }
        
        $stmt->close();
    }
    
} catch (Exception $e) {
    // Rollback transaction if it was started
    // if (isset($conn) && $conn->in_transaction) {
    //     $conn->rollback();
    // }
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save bin data: ' . $e->getMessage()
    ]);
}

// Close connection
if (isset($conn)) {
    $conn->close();
}
?>