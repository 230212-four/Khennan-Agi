<?php
/**
 * System Settings API
 * Get and update system settings
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

try {
    if ($method === 'GET') {
        if ($action === 'all') {
            // Get all settings
            $sql = "SELECT setting_name, setting_value, description, updated_at 
                    FROM system_settings 
                    ORDER BY setting_name";
            
            $result = $conn->query($sql);
            if (!$result) {
                throw new Exception("Query failed: " . $conn->error);
            }
            
            $settings = [];
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_name']] = [
                    'value' => $row['setting_value'],
                    'description' => $row['description'],
                    'updated_at' => $row['updated_at']
                ];
            }
            
            echo json_encode([
                'success' => true,
                'data' => $settings
            ]);
        } else {
            // Get specific setting
            $setting_name = $_GET['name'] ?? null;
            
            if (!$setting_name) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Setting name is required'
                ]);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_name = ?");
            $stmt->bind_param('s', $setting_name);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Setting not found'
                ]);
            } else {
                $row = $result->fetch_assoc();
                echo json_encode([
                    'success' => true,
                    'name' => $setting_name,
                    'value' => $row['setting_value']
                ]);
            }
            
            $stmt->close();
        }
    } elseif ($method === 'POST' || $method === 'PUT') {
        // Update setting
        $input = json_decode(file_get_contents('php://input'), true);
        
        $setting_name = $input['name'] ?? null;
        $setting_value = $input['value'] ?? null;
        $description = $input['description'] ?? null;
        
        if (!$setting_name || $setting_value === null) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Name and value are required'
            ]);
            exit();
        }
        
        // Check if setting exists
        $checkStmt = $conn->prepare("SELECT id FROM system_settings WHERE setting_name = ?");
        $checkStmt->bind_param('s', $setting_name);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update existing
            if ($description) {
                $sql = "UPDATE system_settings SET setting_value = ?, description = ? WHERE setting_name = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sss', $setting_value, $description, $setting_name);
            } else {
                $sql = "UPDATE system_settings SET setting_value = ? WHERE setting_name = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $setting_value, $setting_name);
            }
        } else {
            // Insert new
            if ($description) {
                $sql = "INSERT INTO system_settings (setting_name, setting_value, description) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sss', $setting_name, $setting_value, $description);
            } else {
                $sql = "INSERT INTO system_settings (setting_name, setting_value) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $setting_name, $setting_value);
            }
        }
        
        $checkStmt->close();
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Setting updated successfully',
                'name' => $setting_name,
                'value' => $setting_value
            ]);
        } else {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->close();
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
