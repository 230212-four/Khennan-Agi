<?php
/**
 * Get Sensor Data
 * API endpoint to retrieve sensor data for dashboard
 */

require_once 'config.php';

$action = $_GET['action'] ?? 'latest';
$limit = $_GET['limit'] ?? 50;
$limit = min($limit, 1000); // Max 1000 records

try {
    switch ($action) {
        case 'latest':
            // Get latest sensor reading
            $sql = "SELECT id, temperature, humidity, light_level, motion, 
                           fan_status, lamp_status, music_status, timestamp 
                    FROM sensor_data 
                    ORDER BY timestamp DESC 
                    LIMIT 1";
            break;
            
        case 'recent':
            // Get recent readings (last N records)
            $sql = "SELECT id, temperature, humidity, light_level, motion, 
                           fan_status, lamp_status, music_status, timestamp 
                    FROM sensor_data 
                    ORDER BY timestamp DESC 
                    LIMIT ?";
            break;
            
        case 'hourly':
            // Get hourly averages
            $sql = "SELECT 
                        DATE_FORMAT(timestamp, '%Y-%m-%d %H:00:00') as hour,
                        AVG(temperature) as temperature,
                        AVG(humidity) as humidity,
                        AVG(light_level) as light_level,
                        MAX(motion) as motion,
                        MAX(fan_status) as fan_status,
                        MAX(lamp_status) as lamp_status,
                        MAX(music_status) as music_status,
                        COUNT(*) as reading_count
                    FROM sensor_data
                    WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                    GROUP BY hour
                    ORDER BY hour DESC
                    LIMIT ?";
            break;
            
        case 'daily':
            // Get daily statistics
            $sql = "SELECT 
                        DATE(timestamp) as date,
                        AVG(temperature) as temperature,
                        AVG(humidity) as humidity,
                        AVG(light_level) as light_level,
                        SUM(motion) as motion_events,
                        SUM(fan_status) as fan_on_count,
                        SUM(lamp_status) as lamp_on_count,
                        SUM(music_status) as music_on_count,
                        COUNT(*) as reading_count
                    FROM sensor_data
                    WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                    GROUP BY DATE(timestamp)
                    ORDER BY date DESC
                    LIMIT ?";
            break;
            
        case 'device_logs':
            // Get device control logs
            $sql = "SELECT id, device_name, action, reason, timestamp 
                    FROM device_logs 
                    ORDER BY timestamp DESC 
                    LIMIT ?";
            break;
            
        default:
            throw new Exception("Unknown action: $action");
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    if (in_array($action, ['recent', 'hourly', 'daily', 'device_logs'])) {
        $stmt->bind_param('i', $limit);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    $stmt->close();
    
    if ($action === 'latest' && count($data) == 0) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'No sensor data found'
        ]);
    } else {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'action' => $action,
            'count' => count($data),
            'data' => $data
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error retrieving data: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
