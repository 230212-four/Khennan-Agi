<?php
/**
 * Store Sensor Data
 * Receives data from Arduino and stores in database
 */

require_once 'config.php';

// Get JSON data from request
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate input
if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing JSON data'
    ]);
    exit();
}

// Extract and validate sensor data
$temperature = isset($data['temperature']) ? floatval($data['temperature']) : null;
$humidity = isset($data['humidity']) ? floatval($data['humidity']) : null;
$light_level = isset($data['light_level']) ? intval($data['light_level']) : null;
$motion = isset($data['motion']) ? intval($data['motion']) : 0;
$fan_status = isset($data['fan_status']) ? intval($data['fan_status']) : 0;
$lamp_status = isset($data['lamp_status']) ? intval($data['lamp_status']) : 0;
$music_status = isset($data['music_status']) ? intval($data['music_status']) : 0;

// Check required fields
if ($temperature === null || $humidity === null || $light_level === null) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required sensor data'
    ]);
    exit();
}

try {
    // Insert sensor data
    $sql = "INSERT INTO sensor_data 
            (temperature, humidity, light_level, motion, fan_status, lamp_status, music_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param(
        'ddiiii',
        $temperature,
        $humidity,
        $light_level,
        $motion,
        $fan_status,
        $lamp_status,
        $music_status
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $sensor_id = $conn->insert_id;
    
    // Log device status changes (optional - check against latest record)
    $lastDataSql = "SELECT fan_status, lamp_status, music_status FROM sensor_data 
                    ORDER BY id DESC LIMIT 1 OFFSET 1";
    $lastDataResult = $conn->query($lastDataSql);
    
    if ($lastDataResult && $lastDataResult->num_rows > 0) {
        $lastData = $lastDataResult->fetch_assoc();
        
        // Log fan status change
        if ($fan_status != $lastData['fan_status']) {
            $action = $fan_status ? 'ON' : 'OFF';
            $reason = $fan_status ? 'Temperature threshold exceeded' : 'Temperature below threshold';
            $conn->query("INSERT INTO device_logs (device_name, action, reason) 
                         VALUES ('Fan', '$action', '$reason')");
        }
        
        // Log lamp status change
        if ($lamp_status != $lastData['lamp_status']) {
            $action = $lamp_status ? 'ON' : 'OFF';
            $reason = $lamp_status ? 'Motion detected and low light' : 'No motion or sufficient light';
            $conn->query("INSERT INTO device_logs (device_name, action, reason) 
                         VALUES ('Lamp', '$action', '$reason')");
        }
        
        // Log music status change
        if ($music_status != $lastData['music_status']) {
            $action = $music_status ? 'ON' : 'OFF';
            $reason = $music_status ? 'Motion detected' : 'No motion detected';
            $conn->query("INSERT INTO device_logs (device_name, action, reason) 
                         VALUES ('Music', '$action', '$reason')");
        }
    }
    
    $stmt->close();
    
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Sensor data stored successfully',
        'data_id' => $sensor_id
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error storing data: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
