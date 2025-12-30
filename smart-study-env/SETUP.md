# Smart Study Environment - Quick Setup Guide

## Prerequisites
- XAMPP installed (Apache, PHP 7.4+, MySQL)
- Arduino IDE installed
- ESP32 board support in Arduino IDE
- Basic electronics knowledge

## Step 1: Database Setup (5 minutes)

1. **Start XAMPP** and ensure MySQL is running
2. **Open phpMyAdmin**: `http://localhost/phpmyadmin`
3. **Import Database**:
   - Click "Import" tab
   - Choose: `smart-study-env/web/php/database.sql`
   - Click "Go"
4. **Verify**: You should see `smart_study_env` database

## Step 2: Arduino Configuration (10 minutes)

1. **Install Libraries** in Arduino IDE:
   ```
   Sketch → Include Library → Manage Libraries
   - Search "DHT" → Install "DHT sensor library by Adafruit"
   - Search "ArduinoJson" → Install "ArduinoJson by Benoit Blanchon"
   ```

2. **Configure WiFi** in `smart_study_env.ino`:
   ```cpp
   const char* ssid = "YOUR_WIFI_NAME";
   const char* password = "YOUR_WIFI_PASSWORD";
   const char* serverUrl = "http://YOUR_COMPUTER_IP/smart-study-env/web/php/store_data.php";
   ```

3. **Find Your Computer IP**:
   - Windows: Open PowerShell → `ipconfig` → Look for IPv4 Address
   - Example: `192.168.1.100`

4. **Upload Code**:
   - Select Tools → Board → "ESP32 Dev Module"
   - Select correct COM port
   - Click "Upload"
   - Watch Serial Monitor for connection confirmation

## Step 3: Hardware Wiring (15 minutes)

### Pin Connections (ESP32)

```
DHT22 (Temperature/Humidity):
  - VCC → 3.3V
  - GND → GND
  - DATA → GPIO 4

LDR (Light Sensor):
  - VCC → 3.3V (via resistor)
  - GND → GND
  - OUTPUT → GPIO 34

PIR Sensor (Motion):
  - VCC → 5V or 3.3V
  - GND → GND
  - OUTPUT → GPIO 5

Relay Module (3x):
  - VCC → 5V
  - GND → GND
  - IN1 (Fan) → GPIO 2
  - IN2 (Lamp) → GPIO 3
  - IN3 (Music) → GPIO 6
```

## Step 4: Web Dashboard Setup (5 minutes)

Files are already in place at:
```
C:\xampp\htdocs\KhennanAgi\smart-study-env\
```

1. **Verify Database Config**:
   - Open `web/php/config.php`
   - Ensure settings match your MySQL credentials
   - Default: User=root, Password=(empty)

2. **Access Dashboard**:
   - Open browser: `http://localhost/KhennanAgi/smart-study-env/web/`
   - You should see the dashboard (with no data initially)

## Step 5: Test the System (10 minutes)

### Test Arduino Connection
1. Open Arduino Serial Monitor (Baud 115200)
2. Look for:
   ```
   Connecting to WiFi...
   WiFi connected!
   IP address: 192.168.x.x
   ```

### Test Data Flow
1. Arduino should show sensor readings in Serial Monitor
2. Check MySQL: `SELECT * FROM sensor_data;` (should have records)
3. Dashboard should show real-time data

### Troubleshoot
If no data appears:
1. **Check Arduino Serial Monitor** for connection errors
2. **Ping your Arduino IP** from command line
3. **Check PHP error log**: `C:\xampp\apache\logs\error.log`
4. **Test API directly**: 
   ```
   http://localhost/KhennanAgi/smart-study-env/web/php/get_data.php?action=latest
   ```

## Configuration Thresholds

Edit in Arduino code to adjust:

```cpp
#define TEMP_THRESHOLD_ON 28.0   // Fan turns on at 28°C
#define TEMP_THRESHOLD_OFF 25.0  // Fan turns off at 25°C
#define LIGHT_THRESHOLD 500      // Lamp threshold (0-1000)
#define MOTION_TIMEOUT 600       // Motion timeout in seconds
```

## Dashboard Overview

- **Status Cards**: Current temperature, light, motion, system status
- **Device Status**: Visual indicators for Fan, Lamp, Music (with animations)
- **Charts**: Real-time temperature and light trends
- **Activity Log**: History of device on/off events

## What Happens Automatically

### Fan Control
```
IF temperature >= 28°C
  → Turn ON
ELSE IF temperature <= 25°C
  → Turn OFF
```

### Lamp Control
```
IF motion detected AND light < 500 lux
  → Turn ON
ELSE
  → Turn OFF
```

### Music Control
```
IF motion detected
  → Turn ON
ELSE IF no motion for 10 minutes
  → Turn OFF
```

## Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Arduino won't connect to WiFi | Check SSID/password, ensure 2.4GHz WiFi |
| No data on dashboard | Verify database exists, check PHP config, restart Apache |
| Sensors not responding | Check pin connections, verify libraries installed |
| Arduino crashes | Check power supply, verify pin conflicts |
| Slow updates | Normal - updates every 10 seconds, refresh page if needed |

## Next Steps

1. **Add More Sensors**: CO2, air quality, sound levels
2. **Implement Alerts**: Email/SMS when thresholds exceeded
3. **Schedule Automation**: Different settings for different times
4. **Add User Control**: Manual on/off buttons in dashboard
5. **Data Analytics**: Charts for energy consumption and patterns

## Support Files

- **Arduino Code**: `arduino/smart_study_env.ino`
- **Database Schema**: `web/php/database.sql`
- **API Endpoints**: `web/php/store_data.php`, `get_data.php`
- **Dashboard**: `web/index.php`
- **Styling**: `web/assets/css/style.css`
- **JavaScript**: `web/assets/js/dashboard.js`

---

**All files created successfully!** Your Smart Study Environment system is ready to go. 🎉
