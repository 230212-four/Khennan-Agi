#include <Wire.h>
#include <LiquidCrystal_I2C.h>
#include <DHT.h>
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

// WiFi Credentials
const char* ssid = "YOUR_SSID";
const char* password = "YOUR_PASSWORD";
const char* serverUrl = "http://localhost/smart-study-env/web/php/store_data.php";

// DHT22 Temperature and Humidity Sensor
#define DHTPIN 4
#define DHTTYPE DHT22
DHT dht(DHTPIN, DHTTYPE);

// Pin Definitions
#define LDR_PIN 34           // Light sensor (Analog)
#define PIR_PIN 5            // Motion sensor (Digital)
#define FAN_RELAY_PIN 2      // Fan relay control
#define LAMP_RELAY_PIN 3     // Lamp relay control
#define MUSIC_RELAY_PIN 6    // Music player relay control

// Thresholds
#define TEMP_THRESHOLD_ON 28.0
#define TEMP_THRESHOLD_OFF 25.0
#define LIGHT_THRESHOLD 500  // LDR value threshold
#define MOTION_TIMEOUT 600   // 10 minutes in seconds

// Variables
float temperature = 0;
float humidity = 0;
int lightLevel = 0;
bool motionDetected = false;
unsigned long lastMotionTime = 0;
bool fanStatus = false;
bool lampStatus = false;
bool musicStatus = false;

// Timing
unsigned long lastSensorRead = 0;
unsigned long lastDataSend = 0;
const unsigned long SENSOR_READ_INTERVAL = 5000;   // Read sensors every 5 seconds
const unsigned long DATA_SEND_INTERVAL = 10000;    // Send data every 10 seconds

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  // Initialize pins
  pinMode(PIR_PIN, INPUT);
  pinMode(FAN_RELAY_PIN, OUTPUT);
  pinMode(LAMP_RELAY_PIN, OUTPUT);
  pinMode(MUSIC_RELAY_PIN, OUTPUT);
  
  // Initialize sensors
  dht.begin();
  
  // Connect to WiFi
  connectToWiFi();
  
  Serial.println("Smart Study Environment initialized!");
}

void loop() {
  // Check WiFi connection
  if (WiFi.status() != WL_CONNECTED) {
    connectToWiFi();
  }
  
  unsigned long currentTime = millis();
  
  // Read sensors at specified interval
  if (currentTime - lastSensorRead >= SENSOR_READ_INTERVAL) {
    readSensors();
    lastSensorRead = currentTime;
  }
  
  // Control devices based on sensor readings
  controlDevices();
  
  // Send data to server at specified interval
  if (currentTime - lastDataSend >= DATA_SEND_INTERVAL) {
    sendDataToServer();
    lastDataSend = currentTime;
  }
}

void connectToWiFi() {
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.begin(ssid, password);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\nWiFi connected!");
    Serial.print("IP address: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\nFailed to connect to WiFi");
  }
}

void readSensors() {
  // Read temperature and humidity
  temperature = dht.readTemperature();
  humidity = dht.readHumidity();
  
  // Read light level
  lightLevel = analogRead(LDR_PIN);
  
  // Read motion sensor
  int pirValue = digitalRead(PIR_PIN);
  if (pirValue == HIGH) {
    motionDetected = true;
    lastMotionTime = millis();
    Serial.println("Motion detected!");
  } else {
    // Check if motion timeout has elapsed
    if ((millis() - lastMotionTime) > (MOTION_TIMEOUT * 1000)) {
      motionDetected = false;
    }
  }
  
  // Debug output
  Serial.print("Temp: ");
  Serial.print(temperature);
  Serial.print("°C, Humidity: ");
  Serial.print(humidity);
  Serial.print("%, Light: ");
  Serial.print(lightLevel);
  Serial.print(", Motion: ");
  Serial.println(motionDetected ? "Yes" : "No");
}

void controlDevices() {
  // Fan control based on temperature
  if (temperature >= TEMP_THRESHOLD_ON) {
    digitalWrite(FAN_RELAY_PIN, HIGH);
    fanStatus = true;
  } else if (temperature <= TEMP_THRESHOLD_OFF) {
    digitalWrite(FAN_RELAY_PIN, LOW);
    fanStatus = false;
  }
  
  // Lamp control based on light level and motion
  if (motionDetected && lightLevel < LIGHT_THRESHOLD) {
    digitalWrite(LAMP_RELAY_PIN, HIGH);
    lampStatus = true;
  } else if (!motionDetected || lightLevel >= LIGHT_THRESHOLD) {
    digitalWrite(LAMP_RELAY_PIN, LOW);
    lampStatus = false;
  }
  
  // Music control based on motion
  if (motionDetected) {
    digitalWrite(MUSIC_RELAY_PIN, HIGH);
    musicStatus = true;
  } else {
    digitalWrite(MUSIC_RELAY_PIN, LOW);
    musicStatus = false;
  }
}

void sendDataToServer() {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi not connected, skipping data send");
    return;
  }
  
  HTTPClient http;
  
  // Create JSON payload
  StaticJsonDocument<256> jsonDoc;
  jsonDoc["temperature"] = temperature;
  jsonDoc["humidity"] = humidity;
  jsonDoc["light_level"] = lightLevel;
  jsonDoc["motion"] = motionDetected ? 1 : 0;
  jsonDoc["fan_status"] = fanStatus ? 1 : 0;
  jsonDoc["lamp_status"] = lampStatus ? 1 : 0;
  jsonDoc["music_status"] = musicStatus ? 1 : 0;
  
  String jsonString;
  serializeJson(jsonDoc, jsonString);
  
  // Send POST request
  http.begin(serverUrl);
  http.addHeader("Content-Type", "application/json");
  
  int httpResponseCode = http.POST(jsonString);
  
  if (httpResponseCode > 0) {
    Serial.print("HTTP Response code: ");
    Serial.println(httpResponseCode);
    
    String response = http.getString();
    Serial.println("Response: " + response);
  } else {
    Serial.print("Error code: ");
    Serial.println(httpResponseCode);
  }
  
  http.end();
}
