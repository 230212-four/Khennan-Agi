# Smart Study Environment System

A comprehensive IoT system that monitors and controls environmental conditions in a study space using Arduino sensors and a web-based dashboard.

## Project Overview

The Smart Study Environment system consists of:

1. **Arduino IoT Device** - Collects sensor data and controls devices
2. **Web Dashboard** - Real-time monitoring and visualization
3. **MySQL Database** - Data storage and retrieval
4. **PHP Backend** - API endpoints for data management

## System Architecture

```
┌─────────────────┐
│  Arduino Device │ (Sensors & Controls)
│  - DHT22        │
│  - LDR          │
│  - PIR Motion   │
│  - Relays       │
└────────┬────────┘
         │ HTTP POST (JSON)
         ▼
┌──────────────────┐
│  PHP Backend     │ (Data Processing)
│  - store_data    │
│  - get_data      │
│  - settings      │
└────────┬─────────┘
         │ SQL
         ▼
┌──────────────────┐
│  MySQL Database  │ (Data Storage)
│  - sensor_data   │
│  - device_logs   │
│  - settings      │
└──────────────────┘
         ▲
         │ HTTP GET
┌────────┴─────────┐
│  Web Dashboard   │ (Bootstrap + Chart.js)
│  - Real-time     │
│  - Charts        │
│  - Animations    │
└──────────────────┘
```

## Hardware Requirements

### Arduino Board
- **ESP32** (WiFi enabled) or Arduino with WiFi Shield

### Sensors
- **DHT22** - Temperature and Humidity Sensor
- **LDR (Light Dependent Resistor)** - Light Level Detection
- **PIR Motion Sensor** - Human Presence Detection

### Actuators
- **Relay Module** (3x) - Control Fan, Lamp, and Music Player
- **Power Supply** - Appropriate for your devices

### Connections

```
ESP32 Pin Configuration:
- DHT22 Data → GPIO 4
- LDR → GPIO 34 (ADC)
- PIR → GPIO 5
- Fan Relay → GPIO 2
- Lamp Relay → GPIO 3
- Music Relay → GPIO 6
```

## Software Requirements

### Server Side
- **PHP** 7.4 or higher
- **MySQL** 5.7 or higher
- **XAMPP** or equivalent (Apache + PHP + MySQL)

### Arduino Libraries
```
- DHT Sensor Library
- Wire Library
- LiquidCrystal_I2C
- WiFi Library
- HTTPClient Library
- ArduinoJson Library
```

## Installation Guide

### 1. Database Setup

```sql
-- Import the database schema
mysql -u root -p < smart_study_env/web/php/database.sql

-- Or manually run the SQL file in phpMyAdmin
```

The database creates three main tables:
- `sensor_data` - Stores all sensor readings
- `device_logs` - Records device on/off actions
- `system_settings` - Configuration parameters
- `daily_statistics` - Daily aggregated data

### 2. Arduino Setup

1. **Install Libraries** (Arduino IDE):
   - Sketch → Include Library → Manage Libraries
   - Search and install:
     - DHT sensor library by Adafruit
     - ArduinoJson by Benoit Blanchon
     - HTTPClient (built-in)

2. **Configure WiFi Credentials**:
   ```cpp
   const char* ssid = "YOUR_SSID";
   const char* password = "YOUR_PASSWORD";
   const char* serverUrl = "http://YOUR_IP/smart-study-env/web/php/store_data.php";
   ```

3. **Upload Code**:
   - Open `arduino/smart_study_env.ino`
   - Select Board: Tools → Board → ESP32 Dev Module
   - Select Port and upload

### 3. Web Server Setup

1. **Copy Files** to your webroot:
   ```
   C:\xampp\htdocs\KhennanAgi\smart-study-env\
   ```

2. **Configure Database** in `web/php/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'smart_study_env');
   ```

3. **Start Services**:
   - Open XAMPP Control Panel
   - Start Apache and MySQL

4. **Access Dashboard**:
   - Open browser: `http://localhost/KhennanAgi/smart-study-env/web/`

## File Structure

```
smart-study-env/
├── arduino/
│   └── smart_study_env.ino          # Main Arduino sketch
├── web/
│   ├── index.php                    # Main dashboard
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css            # Dashboard styling with animations
│   │   └── js/
│   │       └── dashboard.js         # Dashboard controller
│   └── php/
│       ├── config.php               # Database configuration
│       ├── database.sql             # Database schema
│       ├── store_data.php           # API: Store sensor data
│       ├── get_data.php             # API: Retrieve sensor data
│       └── settings.php             # API: Manage settings
└── README.md                        # This file
```

## API Endpoints

### Store Sensor Data
**POST** `/php/store_data.php`

Request:
```json
{
  "temperature": 28.5,
  "humidity": 65.3,
  "light_level": 450,
  "motion": 1,
  "fan_status": 1,
  "lamp_status": 0,
  "music_status": 1
}
```

Response:
```json
{
  "success": true,
  "message": "Sensor data stored successfully",
  "data_id": 123
}
```

### Get Latest Data
**GET** `/php/get_data.php?action=latest`

Response:
```json
{
  "success": true,
  "action": "latest",
  "count": 1,
  "data": [{
    "id": 123,
    "temperature": "28.5",
    "humidity": "65.3",
    "light_level": "450",
    "motion": "1",
    "fan_status": "1",
    "lamp_status": "0",
    "music_status": "1",
    "timestamp": "2024-12-30 14:30:45"
  }]
}
```

### Get Recent Data
**GET** `/php/get_data.php?action=recent&limit=50`

### Get Hourly Averages
**GET** `/php/get_data.php?action=hourly`

### Get Daily Statistics
**GET** `/php/get_data.php?action=daily`

### Get Device Logs
**GET** `/php/get_data.php?action=device_logs&limit=10`

### Get Settings
**GET** `/php/settings.php?action=all`

### Update Setting
**POST** `/php/settings.php`

Request:
```json
{
  "name": "temp_threshold_on",
  "value": "28.0",
  "description": "Temperature to turn on fan"
}
```

## Dashboard Features

### Real-time Monitoring
- **Temperature & Humidity** - Current readings with trends
- **Light Level** - Brightness monitoring with status indicator
- **Motion Detection** - Real-time presence detection
- **Device Status** - Visual indicators for Fan, Lamp, Music

### Visualizations
- **Temperature & Humidity Chart** - Line chart showing 24-hour trend
- **Light Level Chart** - Bar chart for brightness patterns
- **Device Activity Log** - Historical record of device actions

### Visual Features
- **Smooth Animations** - CSS transitions for status changes
- **Gradient Effects** - Modern design with color gradients
- **Responsive Design** - Works on desktop, tablet, and mobile
- **Auto-refresh** - Updates every 10 seconds
- **Offline Detection** - Shows system status when disconnected

## Device Control Logic

### Fan Control
- **Turns ON** when temperature ≥ 28°C
- **Turns OFF** when temperature ≤ 25°C
- Prevents rapid on/off cycling

### Lamp Control
- **Turns ON** when:
  - Motion detected AND
  - Light level < 500 lux
- **Turns OFF** when:
  - No motion OR
  - Light level ≥ 500 lux

### Music Control
- **Turns ON** when motion detected
- **Turns OFF** after 10 minutes of no motion
- Provides ambient sound during study sessions

## Configuration Parameters

Edit thresholds in `web/php/config.php` or via the Settings API:

```php
// Temperature thresholds (Celsius)
#define TEMP_THRESHOLD_ON 28.0
#define TEMP_THRESHOLD_OFF 25.0

// Light threshold (LDR value)
#define LIGHT_THRESHOLD 500

// Motion timeout (seconds)
#define MOTION_TIMEOUT 600  // 10 minutes

// Read intervals
const unsigned long SENSOR_READ_INTERVAL = 5000;   // 5 seconds
const unsigned long DATA_SEND_INTERVAL = 10000;    // 10 seconds
```

## Troubleshooting

### Arduino Not Connecting to WiFi
1. Verify SSID and password are correct
2. Check if 2.4GHz WiFi is available (ESP32 doesn't support 5GHz)
3. Check Arduino Serial Monitor for connection status
4. Ensure router allows IoT devices

### No Data Appearing on Dashboard
1. Verify Arduino is connected to WiFi
2. Check PHP error logs: `C:\xampp\apache\logs\error.log`
3. Confirm database is running
4. Test API: `http://localhost/KhennanAgi/smart-study-env/web/php/get_data.php?action=latest`

### Sensors Not Reading Correctly
1. **DHT22**: Check pin connections, may need pull-up resistor
2. **LDR**: Verify analog pin and light exposure
3. **PIR**: Allow 60 seconds warm-up time before testing
4. Check Arduino Serial Monitor for debug output

### MySQL Connection Error
1. Verify MySQL service is running
2. Check credentials in `config.php`
3. Ensure `smart_study_env` database exists
4. Check file permissions on PHP files

## Enhancements & Future Features

- [ ] Mobile app for iOS/Android
- [ ] Email/SMS alerts for threshold violations
- [ ] Machine learning for pattern recognition
- [ ] Voice control integration (Google Assistant, Alexa)
- [ ] Advanced scheduling for study hours
- [ ] Energy consumption tracking
- [ ] Multi-room monitoring
- [ ] User authentication and access control
- [ ] Data export to CSV/PDF
- [ ] Remote device control via dashboard

## Performance Notes

### Data Storage
- Sensor data stored every 5 seconds
- Daily ~17,280 readings (24 hours × 60 min ÷ 5 sec)
- Monthly ~518,400 readings
- Implement data archiving for long-term storage

### Database Optimization
- Indexed on `timestamp` for faster queries
- Consider partition by date for large datasets
- Archive old data quarterly

### Network Optimization
- Batch multiple sensor readings before sending
- Use compression for data transmission
- Implement offline buffer if WiFi drops

## Security Considerations

⚠️ **Important**: This is a demonstration system. For production use:

1. **Add Authentication** - Implement user login/password
2. **Use HTTPS** - Encrypt data in transit
3. **Input Validation** - Sanitize all inputs
4. **API Key Authentication** - Protect API endpoints
5. **CORS Protection** - Restrict origin access
6. **SQL Injection Prevention** - Use parameterized queries (already implemented)
7. **Rate Limiting** - Prevent abuse of API endpoints
8. **Secure Credentials** - Never hardcode sensitive data
9. **Database Backup** - Regular automated backups
10. **Firewall Rules** - Restrict access to database port

## License

This project is provided as-is for educational and research purposes.

## Support & Documentation

For issues or questions:
1. Check the Troubleshooting section above
2. Review Arduino Serial Monitor output
3. Check PHP error logs
4. Verify database connectivity

---

**Version**: 1.0.0  
**Last Updated**: December 30, 2024  
**Author**: Smart Study Environment Team
