<?php
/**
 * Analytics and Statistics
 * Generate reports and statistics from sensor data
 */

require_once 'config.php';

class Analytics {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Get today's statistics
     */
    public function getTodayStats() {
        $sql = "SELECT 
                    COUNT(*) as total_readings,
                    AVG(temperature) as avg_temp,
                    MAX(temperature) as max_temp,
                    MIN(temperature) as min_temp,
                    AVG(humidity) as avg_humidity,
                    MAX(humidity) as max_humidity,
                    MIN(humidity) as min_humidity,
                    AVG(light_level) as avg_light,
                    MAX(light_level) as max_light,
                    MIN(light_level) as min_light,
                    SUM(motion) as motion_events,
                    SUM(fan_status) as fan_on_count,
                    SUM(lamp_status) as lamp_on_count,
                    SUM(music_status) as music_on_count
                FROM sensor_data
                WHERE DATE(timestamp) = CURDATE()";
        
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }
    
    /**
     * Get weekly statistics
     */
    public function getWeeklyStats() {
        $sql = "SELECT 
                    DATE(timestamp) as date,
                    COUNT(*) as total_readings,
                    AVG(temperature) as avg_temp,
                    MAX(temperature) as max_temp,
                    MIN(temperature) as min_temp,
                    AVG(humidity) as avg_humidity,
                    AVG(light_level) as avg_light,
                    SUM(motion) as motion_events,
                    SUM(fan_status) as fan_on_count,
                    SUM(lamp_status) as lamp_on_count,
                    SUM(music_status) as music_on_count
                FROM sensor_data
                WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                GROUP BY DATE(timestamp)
                ORDER BY date DESC";
        
        $result = $this->conn->query($sql);
        $stats = [];
        
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        
        return $stats;
    }
    
    /**
     * Get device runtime hours
     */
    public function getDeviceRuntime() {
        $sql = "SELECT 
                    DATE(timestamp) as date,
                    ROUND(SUM(CASE WHEN fan_status = 1 THEN 1 ELSE 0 END) * 5 / 3600, 2) as fan_hours,
                    ROUND(SUM(CASE WHEN lamp_status = 1 THEN 1 ELSE 0 END) * 5 / 3600, 2) as lamp_hours,
                    ROUND(SUM(CASE WHEN music_status = 1 THEN 1 ELSE 0 END) * 5 / 3600, 2) as music_hours
                FROM sensor_data
                WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(timestamp)
                ORDER BY date DESC";
        
        $result = $this->conn->query($sql);
        $runtime = [];
        
        while ($row = $result->fetch_assoc()) {
            $runtime[] = $row;
        }
        
        return $runtime;
    }
    
    /**
     * Get temperature pattern for a specific hour
     */
    public function getHourlyPattern($hour) {
        $sql = "SELECT 
                    AVG(temperature) as avg_temp,
                    AVG(humidity) as avg_humidity,
                    AVG(light_level) as avg_light,
                    COUNT(*) as reading_count
                FROM sensor_data
                WHERE HOUR(timestamp) = ?
                    AND timestamp >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY HOUR(timestamp)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $hour);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stmt->close();
        return $result->fetch_assoc();
    }
    
    /**
     * Get anomaly detections (unusual readings)
     */
    public function getAnomalies() {
        // Temperature anomalies
        $sql = "SELECT 
                    'Temperature' as type,
                    timestamp,
                    temperature as value,
                    'High Temperature' as description
                FROM sensor_data
                WHERE temperature > 35
                    AND timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                
                UNION
                
                SELECT 
                    'Temperature' as type,
                    timestamp,
                    temperature as value,
                    'Low Temperature' as description
                FROM sensor_data
                WHERE temperature < 15
                    AND timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                
                ORDER BY timestamp DESC
                LIMIT 20";
        
        $result = $this->conn->query($sql);
        $anomalies = [];
        
        while ($row = $result->fetch_assoc()) {
            $anomalies[] = $row;
        }
        
        return $anomalies;
    }
    
    /**
     * Calculate energy consumption estimate
     * Assumes: Fan = 50W, Lamp = 10W, Music = 2W
     */
    public function getEnergyConsumption($days = 7) {
        $sql = "SELECT 
                    DATE(timestamp) as date,
                    ROUND(SUM(CASE WHEN fan_status = 1 THEN 1 ELSE 0 END) * 5 / 3600 * 50, 2) as fan_kwh,
                    ROUND(SUM(CASE WHEN lamp_status = 1 THEN 1 ELSE 0 END) * 5 / 3600 * 10, 2) as lamp_kwh,
                    ROUND(SUM(CASE WHEN music_status = 1 THEN 1 ELSE 0 END) * 5 / 3600 * 2, 2) as music_kwh
                FROM sensor_data
                WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                GROUP BY DATE(timestamp)
                ORDER BY date DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $days);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $consumption = [];
        $total_kwh = 0;
        
        while ($row = $result->fetch_assoc()) {
            $consumption[] = $row;
            $total_kwh += floatval($row['fan_kwh']) + floatval($row['lamp_kwh']) + floatval($row['music_kwh']);
        }
        
        $stmt->close();
        
        return [
            'daily' => $consumption,
            'total_kwh' => round($total_kwh, 2),
            'estimated_cost' => round($total_kwh * 0.12, 2) // $0.12 per kWh
        ];
    }
    
    /**
     * Get comfort index (0-100)
     * Based on temperature and humidity
     */
    public function getComfortIndex() {
        $sql = "SELECT 
                    AVG(temperature) as avg_temp,
                    AVG(humidity) as avg_humidity
                FROM sensor_data
                WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 1 HOUR)";
        
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        
        if (!$row || $row['avg_temp'] === null) {
            return 0;
        }
        
        $temp = floatval($row['avg_temp']);
        $humidity = floatval($row['avg_humidity']);
        
        // Comfort zone: 20-24°C, 40-60% humidity
        $temp_comfort = 100 - abs($temp - 22) * 5;
        $humidity_comfort = 100 - abs($humidity - 50) * 2;
        
        $comfort = ($temp_comfort + $humidity_comfort) / 2;
        return max(0, min(100, intval($comfort)));
    }
    
    /**
     * Clean old data (older than N days)
     */
    public function archiveOldData($days = 90) {
        $sql = "DELETE FROM sensor_data 
                WHERE timestamp < DATE_SUB(NOW(), INTERVAL ? DAY)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $days);
        $success = $stmt->execute();
        
        $deletedRows = $this->conn->affected_rows;
        $stmt->close();
        
        return [
            'success' => $success,
            'deleted_rows' => $deletedRows
        ];
    }
}

// Example usage:
// $analytics = new Analytics($conn);
// $todayStats = $analytics->getTodayStats();
// $weeklyStats = $analytics->getWeeklyStats();
// $comfortIndex = $analytics->getComfortIndex();
// $energyConsumption = $analytics->getEnergyConsumption(7);
?>
