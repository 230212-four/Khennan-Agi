# Hardware Wiring Diagram & Component Guide

## System Overview

```
┌──────────────────────────────────────────────────────┐
│              SMART STUDY ENVIRONMENT                 │
├──────────────────────────────────────────────────────┤
│                                                      │
│   SENSORS → ESP32 → WIFI → SERVER → DATABASE        │
│                  ↓                                   │
│             RELAYS → DEVICES                        │
│                                                      │
└──────────────────────────────────────────────────────┘
```

## Component List

### Microcontroller
- **ESP32 Development Board** (NodeMCU-32S or similar)
  - Features: WiFi, Dual-core processor, 30+ GPIO pins
  - Power: 5V USB or 3.3V regulated supply

### Sensors
1. **DHT22 (AM2302)** - Temperature & Humidity
   - Operating range: -40 to 80°C, 0-100% RH
   - Accuracy: ±0.5°C, ±2% RH
   - Output: Digital signal (single wire)

2. **LDR (Light Dependent Resistor)** - Light Level
   - Type: Cadmium Sulfide (CdS)
   - Resistance range: 200Ω (bright) to 20kΩ (dark)
   - Used with 10kΩ resistor voltage divider

3. **HC-SR501** - PIR Motion Sensor
   - Detection range: 5-7 meters
   - Sensitivity: Adjustable
   - Output: Digital (HIGH=motion, LOW=no motion)
   - Warm-up time: 60 seconds

### Actuators/Relays
- **5V Relay Module** (3-channel)
  - Switching voltage: 5V DC
  - Contact capacity: 10A @ 250V AC
  - One relay per device (Fan, Lamp, Music)

### Power Supply
- **5V USB Power** for ESP32
- **12V Power Supply** for relay coils (optional)
- **Appropriate AC power** for connected devices

### Additional Components
- **10kΩ Resistor** - LDR voltage divider
- **4.7kΩ Resistor** - DHT22 pull-up (if needed)
- **Jumper wires** - Male-to-female, male-to-male
- **Breadboard** - For prototyping
- **USB Cable** - For uploading code and power

## Detailed Wiring Diagram

### ESP32 Pin Configuration

```
                    ┌─────────────┐
                    │    ESP32    │
                 ┌──┤             ├──┐
                 │  │             │  │
            3V3 ─┤  ├───────────┬┤  ├─ GND
                 │  │  GPIO     │ │  │
           GPIO4 ─┤  ├─ DHT22   │ │  │
           GPIO5 ─┤  ├─ PIR     │ │  │
           GPIO2 ─┤  ├─ Fan     │ │  │
           GPIO3 ─┤  ├─ Lamp    │ │  │
           GPIO6 ─┤  ├─ Music   │ │  │
          GPIO34 ─┤  ├─ LDR     │ │  │
                 │  │           │ │  │
            5V  ─┤  ├───────────┘│  ├─ GND
                 │  │            │  │
                 └──┤            ├──┘
                    └─────────────┘
```

### Power Distribution

```
USB 5V ──┬──→ ESP32 5V input
         │
         ├──→ Relay Module VCC
         │
         └──→ Voltage Regulator → 3.3V rail (if needed)

GND ─────┬──→ ESP32 GND
         │
         ├──→ Relay Module GND
         │
         ├──→ All sensor GND
         │
         └──→ Device GND
```

## Sensor Wiring Details

### DHT22 Temperature & Humidity Sensor

```
DHT22 Pin Layout:
Pin 1 (VCC)  ────→ 3.3V
Pin 2 (DATA) ────→ GPIO 4 (with 4.7kΩ pull-up to 3.3V)
Pin 3 (NC)   ────→ Not Connected
Pin 4 (GND)  ────→ GND

Schematic:
      3.3V
        │
       4.7kΩ resistor (pull-up)
        │
GPIO4 ──┴──→ DHT22 Data Pin
        
GND ────────→ DHT22 GND
3.3V ───────→ DHT22 VCC
```

### LDR Light Sensor

```
LDR with Voltage Divider:

    3.3V
     │
    10kΩ resistor (R1)
     │
     ├──→ GPIO34 (ADC) - Analog input
     │
    LDR (R2 - varies with light)
     │
    GND

Voltage at GPIO34 varies from:
- Low light (dark): ~2.5V
- High light (bright): ~0.5V

LDR Resistance:
- Bright sunlight: ~200Ω
- Indoor light: ~1kΩ
- Darkness: ~20kΩ
```

### PIR Motion Sensor

```
HC-SR501 Pin Layout:
VCC ─────→ 5V (or 3.3V depending on module)
GND ─────→ GND
OUT ─────→ GPIO 5

Jumpers on sensor:
- Sensitivity: Rotate potentiometer to adjust range
- Trigger Mode: Set for repeating trigger
- Time Delay: Adjust timeout (typically 5-300 sec)

Signal output:
- HIGH (3.3V): Motion detected
- LOW (0V): No motion

Typical operation:
1. Power on → 60 second warm-up
2. When motion detected → Output goes HIGH
3. Stays HIGH during continuous motion
4. Goes LOW after ~3 minutes of no motion
```

## Relay Module Wiring

### 5V Relay Module (3-channel)

```
Module Pins:
VCC ──→ 5V power
GND ──→ GND
IN1 ──→ GPIO 2 (Fan relay control)
IN2 ──→ GPIO 3 (Lamp relay control)
IN3 ──→ GPIO 6 (Music relay control)

Relay Contact Configuration (Typical):
- Common (COM)
- Normally Open (NO)
- Normally Closed (NC)

Connection:
GPIO ──→ Relay INPUT
Common ──→ Device Power
NO ──→ Device Hot wire (switched connection)

When GPIO goes LOW (relay activated):
- NO contact closes → Device turns ON
- NC contact opens

When GPIO goes HIGH (relay deactivated):
- NO contact opens → Device turns OFF
- NC contact closes
```

### Device Connections

```
FAN RELAY:
                     ┌─── Relay COM
              Relay IN1 (GPIO 2)
                     │
    AC Power ────────┼─── Relay NO ──→ Fan Motor
        Hot          │
                     └─── Relay NC

LAMP RELAY:
                     ┌─── Relay COM
              Relay IN2 (GPIO 3)
                     │
    AC Power ────────┼─── Relay NO ──→ Lamp/Bulb
        Hot          │
                     └─── Relay NC

MUSIC RELAY (Audio System):
                     ┌─── Relay COM
              Relay IN3 (GPIO 6)
                     │
    AC Power ────────┼─── Relay NO ──→ Speaker/Player
        Hot          │
                     └─── Relay NC
```

## Complete Wiring List

### Power Connections
```
USB 5V (Red)   → ESP32 5V Pin
USB GND (Black) → ESP32 GND Pin
                → All GND points (common ground)
                → Relay Module GND
                → All sensors GND
```

### Sensor Connections
```
DHT22:
  - VCC (Pin 1) → 3.3V
  - DATA (Pin 2) → GPIO 4
  - GND (Pin 4) → GND
  
LDR:
  - One side → 3.3V (via 10kΩ resistor)
  - Other side → GPIO 34 and GND (via voltage divider)
  
PIR Sensor:
  - VCC → 3.3V or 5V
  - GND → GND
  - OUT → GPIO 5
```

### Relay Connections
```
Relay Module:
  - VCC → 5V
  - GND → GND
  - IN1 → GPIO 2 (Fan)
  - IN2 → GPIO 3 (Lamp)
  - IN3 → GPIO 6 (Music)

Device Load:
  - COM → Live wire from AC
  - NO → Device to be controlled
  - GND → Neutral return path
```

## Pin Summary Table

| Component | Pin Type | ESP32 GPIO | Notes |
|-----------|----------|-----------|-------|
| DHT22 | Digital | GPIO 4 | Single-wire, pull-up included in library |
| LDR | Analog | GPIO 34 (ADC0) | 0-4095 range, voltage divider |
| PIR | Digital | GPIO 5 | HIGH = motion detected |
| Fan Relay | Digital | GPIO 2 | LOW = relay ON |
| Lamp Relay | Digital | GPIO 3 | LOW = relay ON |
| Music Relay | Digital | GPIO 6 | LOW = relay ON |
| 3.3V Rail | Power | 3V3 | For sensors |
| 5V Rail | Power | 5V | For relays |
| Ground | Ground | GND | Common ground for all |

## Testing Checklist

- [ ] All connections secure and no loose wires
- [ ] Correct voltage at each point (use multimeter)
- [ ] Sensors showing appropriate readings
- [ ] PIR sensor gets 60-second warm-up
- [ ] Relay module LEDs light up when GPIO goes LOW
- [ ] No short circuits between power and ground
- [ ] USB power delivers proper voltage
- [ ] All components firmly seated (no loose headers)

## Troubleshooting Guide

### Sensor Not Reading
1. Check voltage at sensor with multimeter
2. Verify GPIO pin connections
3. Test with Serial Monitor output
4. Check for loose wires
5. Try different GPIO pin

### Relay Not Switching
1. Verify relay module is powered (check LED)
2. Test GPIO output with Serial.println()
3. Check relay coil voltage is correct
4. Verify relay socket not damaged
5. Test relay with direct 5V (bypass GPIO)

### WiFi Not Connecting
1. Check SSID and password
2. Ensure 2.4GHz WiFi available
3. Check signal strength
4. Verify router allows IoT devices
5. Restart router and ESP32

### Unstable Readings
1. Add capacitors near sensor power (0.1µF)
2. Ensure proper grounding
3. Keep sensor wires away from power lines
4. Use shielded cables if needed
5. Add delays between readings

## Safety Considerations

⚠️ **IMPORTANT WARNINGS**

1. **High Voltage**: AC mains are dangerous
   - Never touch relay contacts during operation
   - Use proper insulation
   - Install safety cover over relay

2. **Power Supply**:
   - Use regulated 5V supply for relays
   - Don't exceed max ratings
   - Add fuses for protection

3. **Moisture**:
   - Protect circuit from water splashes
   - DHT22 sensitive to humidity
   - Use waterproof enclosure if needed

4. **Heat**:
   - Ensure proper ventilation
   - Monitor ESP32 temperature
   - Don't block fan relay

## Component Specifications

### ESP32 Pins Characteristics
- GPIO Max Current: 12 mA per pin
- Total GPIO Max: 40 mA
- ADC Resolution: 12-bit (0-4095)
- PWM Channels: 16

### Voltage Levels
- GPIO Input High: 2.1V - 5.5V
- GPIO Input Low: 0V - 0.8V
- GPIO Output High: 3.3V
- GPIO Output Low: 0V

### Power Consumption
- ESP32 Module: ~160 mA (WiFi active)
- Relay Module: ~100 mA per relay (activated)
- DHT22: ~1 mA (average)
- PIR Sensor: ~65 mA
- LDR: Negligible

**Total Peak Current**: ~500 mA (with all relays on)

---

**Recommended**: Use quality jumper wires and breadboard connections. Test each component before full assembly.
