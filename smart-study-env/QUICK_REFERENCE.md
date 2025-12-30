# Smart Study Environment - Quick Reference Guide

## 🚀 5-Minute Quick Start

### Step 1: Database
```sql
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "Import"
3. Choose: smart-study-env/web/php/database.sql
4. Click "Go" ✓
```

### Step 2: Arduino
```
1. Edit: arduino/smart_study_env.ino
2. Change SSID and PASSWORD to your WiFi
3. Change SERVER IP address
4. Upload to ESP32 ✓
```

### Step 3: Web
```
1. Ensure Apache & MySQL running
2. Access: http://localhost/KhennanAgi/smart-study-env/web/
3. Wait 30 seconds for data ✓
```

---

## 📊 Dashboard Quick Reference

### Cards (Top Row)
| Card | Shows | Updates |
|------|-------|---------|
| Temperature | °C & Humidity % | Every 10s |
| Light Level | Lux value & status | Every 10s |
| Motion | Detected/Not detected | Real-time |
| System | Status & read count | Every 10s |

### Device Status (Middle Row)
| Device | Activates When | Color |
|--------|----------------|-------|
| Fan | Temp ≥ 28°C | Red glow |
| Lamp | Motion + Light<500 | Yellow glow |
| Music | Motion detected | Purple glow |

### Charts (Bottom)
- **Left**: Temperature & Humidity trend
- **Right**: Light level history
- **Updates**: Every 15 seconds
- **Data Points**: Last 24 readings

### Activity Log
- **Shows**: Device on/off events
- **Updates**: Every 30 seconds
- **Limit**: Last 10 events

---

## 🔌 Hardware PIN Map

```
ESP32 PIN CONNECTIONS:
┌─────────────────────────────┐
│ 3V3 ─┬─ DHT22 VCC          │
│     ├─ LDR (divider)       │
│     └─ PIR VCC (optional)  │
│                             │
│ GPIO4 ────── DHT22 DATA    │
│ GPIO34 ───── LDR Signal    │
│ GPIO5 ─────── PIR Output   │
│                             │
│ GPIO2 ─ Fan Relay IN       │
│ GPIO3 ─ Lamp Relay IN      │
│ GPIO6 ─ Music Relay IN     │
│                             │
│ 5V ─┬─ Relay Module VCC    │
│    └─ Relay Coils          │
│                             │
│ GND ─ All grounds (common) │
└─────────────────────────────┘
```

---

## 🔧 Configuration Values

### Arduino Thresholds (Editable)
```cpp
TEMP_THRESHOLD_ON = 28.0°C    // Fan turns on
TEMP_THRESHOLD_OFF = 25.0°C   // Fan turns off
LIGHT_THRESHOLD = 500         // Lamp activates
MOTION_TIMEOUT = 600 seconds  // Motion timeout
```

### Data Intervals
```cpp
SENSOR_READ_INTERVAL = 5 seconds   // Read sensors
DATA_SEND_INTERVAL = 10 seconds    // Send to server
```

### Database Config (php/config.php)
```php
DB_HOST = 'localhost'
DB_USER = 'root'
DB_PASSWORD = ''
DB_NAME = 'smart_study_env'
```

---

## 📡 API Endpoints

### Store Data (Arduino → Server)
```
POST /smart-study-env/web/php/store_data.php
Content-Type: application/json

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

### Get Latest Data (Dashboard → Server)
```
GET /smart-study-env/web/php/get_data.php?action=latest
Returns: Latest single sensor reading
```

### Get Recent Data
```
GET /smart-study-env/web/php/get_data.php?action=recent&limit=50
Returns: Last 50 readings
```

### Get Charts Data
```
GET /smart-study-env/web/php/get_data.php?action=hourly
GET /smart-study-env/web/php/get_data.php?action=daily
```

### Get Activity Logs
```
GET /smart-study-env/web/php/get_data.php?action=device_logs&limit=10
Returns: Last 10 device actions
```

---

## 🐛 Troubleshooting Quick Guide

### No Data on Dashboard
1. **Check Arduino Serial Monitor**
   - Look for: "WiFi connected!" message
   - Check IP address assigned
   - Watch for HTTP response code

2. **Check Database**
   - phpMyAdmin → sensor_data table
   - Should have new records

3. **Check Network**
   - Arduino and computer on same WiFi
   - Verify IP address in Arduino code
   - Ping Arduino from command line

### Sensors Not Reading
| Sensor | Symptom | Fix |
|--------|---------|-----|
| DHT22 | Always 0 | Check GPIO4, add pull-up |
| LDR | Always max | Check voltage divider |
| PIR | Always low | Wait 60s warm-up |

### Relays Not Responding
1. Check GPIO pins (2, 3, 6) with Serial.println()
2. Verify relay module receives 5V
3. Check relay LED lights when GPIO goes LOW
4. Test relay with direct 5V (bypass GPIO)

### Dashboard Blank
1. Clear browser cache (Ctrl+Shift+Del)
2. Restart browser
3. Check browser console (F12) for errors
4. Verify PHP/MySQL running
5. Test: http://localhost/KhennanAgi/smart-study-env/web/php/get_data.php?action=latest

---

## 📁 File Structure Quick Reference

```
smart-study-env/
├── Arduino Firmware
│   └── arduino/smart_study_env.ino
├── Web Frontend
│   ├── web/index.php
│   ├── web/assets/css/style.css
│   └── web/assets/js/dashboard.js
├── PHP Backend
│   ├── web/php/config.php
│   ├── web/php/store_data.php
│   ├── web/php/get_data.php
│   ├── web/php/settings.php
│   ├── web/php/SystemSettings.php
│   └── web/php/Analytics.php
├── Database
│   └── web/php/database.sql
└── Documentation
    ├── README.md (Full docs)
    ├── SETUP.md (This file)
    ├── HARDWARE.md (Wiring guide)
    └── PROJECT_SUMMARY.md (Overview)
```

---

## ⚡ Performance Tips

### Optimize Dashboard Speed
- Clear browser cache regularly
- Close unused tabs
- Use modern browser (Chrome, Firefox)
- Check WiFi signal strength

### Optimize Arduino
- Adjust SENSOR_READ_INTERVAL to 10s if WiFi slow
- Increase DATA_SEND_INTERVAL for less network load
- Monitor serial output for delays

### Optimize Database
- Archive data older than 90 days
- Run maintenance: OPTIMIZE TABLE sensor_data
- Check indexes are created

---

## 🔐 Security Checklist

### Before Production Use
- [ ] Change default MySQL password
- [ ] Add HTTPS/SSL certificate
- [ ] Implement user authentication
- [ ] Add API rate limiting
- [ ] Validate all user inputs
- [ ] Enable firewall
- [ ] Regular database backups
- [ ] Monitor error logs
- [ ] Keep software updated

---

## 🎯 Control Logic Summary

### Device Automation Decision Tree

```
┌─ Temperature ≥ 28°C?
│  └─ YES → Fan ON (stays on until < 25°C)
│  └─ NO → Check Temperature < 25°C
│        └─ YES → Fan OFF
│        └─ NO → Keep current state

┌─ Motion Detected?
│  └─ YES
│     └─ Light < 500?
│        └─ YES → Lamp ON
│        └─ NO → Lamp OFF
│     └─ Music ON
│  └─ NO
│     └─ Lamp OFF
│     └─ No motion for 10 min?
│        └─ YES → Music OFF
│        └─ NO → Keep Music ON
```

---

## 🎓 Learning Path

### Beginner
1. Read README.md
2. Follow SETUP.md
3. Run system as-is
4. Observe data flow

### Intermediate
1. Modify temperature thresholds
2. Add new sensor types
3. Change animation timing
4. Add new device
5. Export data to CSV

### Advanced
1. Implement user authentication
2. Add database replication
3. Create mobile app
4. Implement machine learning
5. Add voice control

---

## 📱 Mobile Access

### From Phone on Same Network
```
1. Get computer IP: ipconfig (Windows)
2. Phone browser: http://COMPUTER_IP/KhennanAgi/smart-study-env/web/
3. Should show dashboard
```

### Notes
- Mobile layout responsive
- Touch-friendly interface
- Works on any smartphone
- Requires same WiFi network

---

## 🆘 Emergency Shutdown

If system behaves abnormally:

1. **Immediate**: Unplug Arduino power
2. **Stop Arduino**: Close Serial Monitor
3. **Stop Devices**: Turn off relays manually
4. **Check Database**: Any error entries?
5. **Review Logs**: Arduino serial output

### Reset System
1. Power off Arduino (10 seconds)
2. Clear any stuck relays
3. Power on Arduino
4. Watch serial monitor for startup
5. Wait for WiFi connection

---

## 📞 Common Questions

**Q: How often does data update?**
A: Every 10 seconds on dashboard, but Arduino reads every 5 seconds

**Q: Can I control devices manually?**
A: Currently automatic only. Can add manual controls in future version.

**Q: What if WiFi drops?**
A: Arduino will attempt to reconnect automatically (every 10 seconds)

**Q: How much data is stored?**
A: ~500MB per month at default rate (1 reading every 5 seconds)

**Q: Can I add more sensors?**
A: Yes! Add GPIO pin and modify Arduino sketch + database schema

**Q: Is it secure?**
A: Basic implementation. Add authentication for production use.

---

## 🔗 Quick Links

- Dashboard: `http://localhost/KhennanAgi/smart-study-env/web/`
- phpMyAdmin: `http://localhost/phpmyadmin`
- Full Docs: `smart-study-env/README.md`
- Hardware Guide: `smart-study-env/HARDWARE.md`

---

**Last Updated**: December 30, 2024
**Version**: 1.0.0
**Status**: ✅ Ready for Use
