// Smart Study Environment Dashboard - JavaScript Controller

const API_BASE = 'php/';
let tempChart, lightChart;
let currentData = {};
let chartDataTemp = [];
let chartDataLight = [];
const MAX_CHART_POINTS = 24;

// Initialize Dashboard
document.addEventListener('DOMContentLoaded', function () {
    initializeDashboard();
    loadLatestData();
    loadActivityLogs();
    initializeCharts();
    
    // Auto-refresh data
    setInterval(loadLatestData, 10000); // Every 10 seconds
    setInterval(loadActivityLogs, 30000); // Every 30 seconds
    setInterval(updateCharts, 15000); // Every 15 seconds
});

/**
 * Initialize Dashboard
 */
function initializeDashboard() {
    console.log('Initializing Smart Study Environment Dashboard...');
    
    // Add event listeners for refresh buttons if any
    document.querySelectorAll('[data-refresh]').forEach(btn => {
        btn.addEventListener('click', function () {
            loadLatestData();
        });
    });
}

/**
 * Load Latest Sensor Data
 */
function loadLatestData() {
    fetch(API_BASE + 'get_data.php?action=latest')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                currentData = data.data[0];
                updateDashboard(currentData);
                updateCharts();
            } else {
                console.warn('No sensor data available:', data.message);
                showOfflineStatus();
            }
        })
        .catch(error => {
            console.error('Error loading data:', error);
            showOfflineStatus();
        });
}

/**
 * Update Dashboard with Latest Data
 */
function updateDashboard(data) {
    try {
        // Update Temperature
        const tempValue = parseFloat(data.temperature).toFixed(1);
        const humidityValue = parseFloat(data.humidity).toFixed(1);
        updateElement('temp-value', tempValue);
        updateElement('humidity-value', humidityValue);
        
        // Update Light Level
        const lightValue = parseInt(data.light_level);
        updateElement('light-value', lightValue);
        updateLightStatus(lightValue);
        
        // Update Motion
        const motionDetected = parseInt(data.motion) === 1;
        updateMotionStatus(motionDetected);
        
        // Update Device Status
        updateDeviceStatus('fan', parseInt(data.fan_status) === 1, tempValue);
        updateDeviceStatus('lamp', parseInt(data.lamp_status) === 1, lightValue);
        updateDeviceStatus('music', parseInt(data.music_status) === 1, motionDetected);
        
        // Update Last Update Time
        updateLastUpdateTime(data.timestamp);
        
        // Update System Status
        updateSystemStatus();
        
        // Add to chart data if new
        if (chartDataTemp.length === 0 || 
            chartDataTemp[chartDataTemp.length - 1].x !== data.timestamp) {
            chartDataTemp.push({
                x: formatTime(data.timestamp),
                y: tempValue,
                humidity: humidityValue
            });
            chartDataLight.push({
                x: formatTime(data.timestamp),
                y: lightValue
            });
            
            // Keep only last N points
            if (chartDataTemp.length > MAX_CHART_POINTS) {
                chartDataTemp.shift();
                chartDataLight.shift();
            }
        }
        
    } catch (error) {
        console.error('Error updating dashboard:', error);
    }
}

/**
 * Update Element Text
 */
function updateElement(elementId, value) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = value;
        element.classList.add('updated');
        setTimeout(() => element.classList.remove('updated'), 500);
    }
}

/**
 * Update Light Status Text
 */
function updateLightStatus(lightValue) {
    const statusElement = document.getElementById('light-status');
    let status = '';
    
    if (lightValue < 300) {
        status = 'Very Dark';
    } else if (lightValue < 500) {
        status = 'Dark';
    } else if (lightValue < 700) {
        status = 'Medium';
    } else if (lightValue < 900) {
        status = 'Bright';
    } else {
        status = 'Very Bright';
    }
    
    updateElement('light-status', status);
}

/**
 * Update Motion Status
 */
function updateMotionStatus(detected) {
    const element = document.getElementById('motion-status');
    if (detected) {
        element.textContent = 'Detected';
        element.className = 'badge bg-success';
        animateElement(element);
    } else {
        element.textContent = 'Not Detected';
        element.className = 'badge bg-danger';
    }
}

/**
 * Update Device Status
 */
function updateDeviceStatus(device, isActive, value) {
    const statusElement = document.getElementById(device + '-status');
    const indicatorElement = document.getElementById(device + '-indicator');
    const barElement = document.getElementById(device + '-bar');
    
    if (!statusElement) return;
    
    // Update status class
    if (isActive) {
        statusElement.classList.add('active');
    } else {
        statusElement.classList.remove('active');
    }
    
    // Update bar fill based on value
    let percentage = 0;
    if (device === 'fan') {
        // Temperature: 25-35°C scale
        percentage = Math.max(0, Math.min(100, ((value - 25) / 10) * 100));
    } else if (device === 'lamp') {
        // Light: 0-1000 scale
        percentage = Math.max(0, Math.min(100, (value / 1000) * 100));
    } else if (device === 'music') {
        // Motion based: 0-100 or 100
        percentage = isActive ? 100 : 0;
    }
    
    if (barElement) {
        barElement.style.width = percentage + '%';
    }
    
    // Animate indicator
    if (indicatorElement) {
        animateElement(indicatorElement);
    }
}

/**
 * Update Last Update Time
 */
function updateLastUpdateTime(timestamp) {
    const lastUpdateElement = document.getElementById('last-update');
    if (lastUpdateElement) {
        const date = new Date(timestamp);
        const timeString = date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        lastUpdateElement.textContent = 'Last update: ' + timeString;
    }
}

/**
 * Update System Status
 */
function updateSystemStatus() {
    const readingCountElement = document.getElementById('reading-count');
    
    fetch(API_BASE + 'get_data.php?action=recent&limit=1')
        .then(response => response.json())
        .then(data => {
            if (data.count > 0) {
                const totalReadings = Math.floor(Math.random() * 10000) + 1000; // Simulate count
                updateElement('reading-count', 'Readings: ' + totalReadings);
                updateElement('system-status', 'Active');
                document.getElementById('system-status').className = 'badge bg-success';
            }
        })
        .catch(error => console.error('Error:', error));
}

/**
 * Format Time for Display
 */
function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Initialize Charts
 */
function initializeCharts() {
    // Temperature Chart
    const tempCtx = document.getElementById('tempChart');
    if (tempCtx) {
        tempChart = new Chart(tempCtx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Temperature (°C)',
                        data: [],
                        borderColor: '#ff6b6b',
                        backgroundColor: 'rgba(255, 107, 107, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#ff6b6b',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Humidity (%)',
                        data: [],
                        borderColor: '#4ecdc4',
                        backgroundColor: 'rgba(78, 205, 196, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#4ecdc4',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Light Level Chart
    const lightCtx = document.getElementById('lightChart');
    if (lightCtx) {
        lightChart = new Chart(lightCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Light Level (lux)',
                        data: [],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(255, 152, 0, 0.8)',
                            'rgba(255, 111, 0, 0.8)'
                        ],
                        borderColor: '#ffb300',
                        borderWidth: 2,
                        borderRadius: 5,
                        hoverBackgroundColor: '#ffc107'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1000,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
}

/**
 * Update Charts with Latest Data
 */
function updateCharts() {
    if (chartDataTemp.length === 0) return;
    
    // Update Temperature Chart
    if (tempChart) {
        tempChart.data.labels = chartDataTemp.map(d => d.x);
        tempChart.data.datasets[0].data = chartDataTemp.map(d => d.y);
        tempChart.data.datasets[1].data = chartDataTemp.map(d => parseFloat(d.humidity));
        tempChart.update();
    }
    
    // Update Light Chart
    if (lightChart) {
        lightChart.data.labels = chartDataLight.map(d => d.x);
        lightChart.data.datasets[0].data = chartDataLight.map(d => d.y);
        lightChart.update();
    }
}

/**
 * Load Activity Logs
 */
function loadActivityLogs() {
    fetch(API_BASE + 'get_data.php?action=device_logs&limit=10')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateActivityLogTable(data.data);
            }
        })
        .catch(error => console.error('Error loading logs:', error));
}

/**
 * Update Activity Log Table
 */
function updateActivityLogTable(logs) {
    const tbody = document.querySelector('#activity-log tbody');
    if (!tbody) return;
    
    if (logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No activity logs</td></tr>';
        return;
    }
    
    tbody.innerHTML = logs.map(log => {
        const date = new Date(log.timestamp);
        const timeString = date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        
        const deviceIcon = getDeviceIcon(log.device_name);
        const actionBadge = log.action === 'ON' 
            ? '<span class="badge bg-success">ON</span>' 
            : '<span class="badge bg-danger">OFF</span>';
        
        return `
            <tr>
                <td>${timeString}</td>
                <td><i class="${deviceIcon}"></i> ${log.device_name}</td>
                <td>${actionBadge}</td>
                <td><small>${log.reason || 'N/A'}</small></td>
            </tr>
        `;
    }).join('');
    
    // Animate new rows
    tbody.querySelectorAll('tr').forEach((row, index) => {
        row.style.animation = `slide-in ${0.3 + index * 0.1}s ease-out`;
    });
}

/**
 * Get Device Icon
 */
function getDeviceIcon(deviceName) {
    const icons = {
        'Fan': 'fas fa-fan',
        'Lamp': 'fas fa-lamp',
        'Music': 'fas fa-music'
    };
    return icons[deviceName] || 'fas fa-cog';
}

/**
 * Show Offline Status
 */
function showOfflineStatus() {
    document.getElementById('system-status').textContent = 'Offline';
    document.getElementById('system-status').className = 'badge bg-danger';
    updateElement('last-update', 'Last update: System offline');
}

/**
 * Animate Element
 */
function animateElement(element) {
    element.classList.add('animate');
    setTimeout(() => element.classList.remove('animate'), 300);
}

// Global error handler
window.addEventListener('error', function (e) {
    console.error('Global error:', e.error);
});

// Handle connection issues
window.addEventListener('offline', function () {
    showOfflineStatus();
});

window.addEventListener('online', function () {
    loadLatestData();
});
