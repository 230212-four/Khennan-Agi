<?php
/**
 * System Settings Helper
 * Provides functions for managing system settings
 */

require_once 'config.php';

class SystemSettings {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Get all settings
     */
    public function getAll() {
        $sql = "SELECT * FROM system_settings ORDER BY setting_name";
        $result = $this->conn->query($sql);
        
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_name']] = [
                'value' => $row['setting_value'],
                'description' => $row['description']
            ];
        }
        
        return $settings;
    }
    
    /**
     * Get specific setting
     */
    public function get($name) {
        $stmt = $this->conn->prepare("SELECT setting_value FROM system_settings WHERE setting_name = ?");
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['setting_value'];
        }
        
        $stmt->close();
        return null;
    }
    
    /**
     * Update or create setting
     */
    public function set($name, $value, $description = null) {
        // Check if exists
        $checkStmt = $this->conn->prepare("SELECT id FROM system_settings WHERE setting_name = ?");
        $checkStmt->bind_param('s', $name);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update
            if ($description) {
                $sql = "UPDATE system_settings SET setting_value = ?, description = ? WHERE setting_name = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param('sss', $value, $description, $name);
            } else {
                $sql = "UPDATE system_settings SET setting_value = ? WHERE setting_name = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param('ss', $value, $name);
            }
        } else {
            // Insert
            if ($description) {
                $sql = "INSERT INTO system_settings (setting_name, setting_value, description) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param('sss', $name, $value, $description);
            } else {
                $sql = "INSERT INTO system_settings (setting_name, setting_value) VALUES (?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param('ss', $name, $value);
            }
        }
        
        $checkStmt->close();
        return $stmt->execute();
    }
    
    /**
     * Get configuration as array for Arduino
     */
    public function getArduinoConfig() {
        return [
            'temp_threshold_on' => floatval($this->get('temp_threshold_on')),
            'temp_threshold_off' => floatval($this->get('temp_threshold_off')),
            'light_threshold' => intval($this->get('light_threshold')),
            'motion_timeout' => intval($this->get('motion_timeout')),
            'sensor_read_interval' => intval($this->get('sensor_read_interval')),
            'data_send_interval' => intval($this->get('data_send_interval'))
        ];
    }
}

// Example usage:
// $settings = new SystemSettings($conn);
// $tempOn = $settings->get('temp_threshold_on');
// $settings->set('temp_threshold_on', '30.0', 'Temperature to turn on fan');
// $config = $settings->getArduinoConfig();
?>
