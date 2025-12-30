-- Smart Study Environment Database Schema

CREATE DATABASE IF NOT EXISTS smart_study_env;
USE smart_study_env;

-- Sensor Data Table
CREATE TABLE IF NOT EXISTS sensor_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    temperature FLOAT NOT NULL,
    humidity FLOAT NOT NULL,
    light_level INT NOT NULL,
    motion BOOLEAN NOT NULL,
    fan_status BOOLEAN NOT NULL,
    lamp_status BOOLEAN NOT NULL,
    music_status BOOLEAN NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Device Control Log Table
CREATE TABLE IF NOT EXISTS device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_name VARCHAR(50) NOT NULL,
    action VARCHAR(20) NOT NULL, -- 'ON' or 'OFF'
    reason VARCHAR(100),
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timestamp (timestamp),
    INDEX idx_device (device_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- System Settings Table
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO system_settings (setting_name, setting_value, description) VALUES
('temp_threshold_on', '28.0', 'Temperature to turn on fan (Celsius)'),
('temp_threshold_off', '25.0', 'Temperature to turn off fan (Celsius)'),
('light_threshold', '500', 'Light level threshold for lamp control'),
('motion_timeout', '600', 'Time in seconds before considering no motion'),
('sensor_read_interval', '5', 'Sensor read interval in seconds'),
('data_send_interval', '10', 'Data send interval in seconds');

-- Daily Statistics Table
CREATE TABLE IF NOT EXISTS daily_statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL UNIQUE,
    avg_temperature FLOAT,
    avg_humidity FLOAT,
    avg_light_level INT,
    motion_events INT,
    fan_runtime_minutes INT,
    lamp_runtime_minutes INT,
    music_runtime_minutes INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
