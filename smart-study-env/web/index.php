<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Study Environment Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-leaf"></i> Smart Study Environment
            </span>
            <div class="text-white">
                <small id="last-update">Last update: --:-- --</small>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Status Cards Row -->
        <div class="row mb-4">
            <!-- Temperature Card -->
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card status-card temperature-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title text-muted">Temperature</h6>
                                <div class="sensor-value">
                                    <span id="temp-value">--</span>
                                    <span class="unit">°C</span>
                                </div>
                                <small class="text-muted">Humidity: <span id="humidity-value">--</span>%</small>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-thermometer-half"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Light Level Card -->
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card status-card light-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title text-muted">Light Level</h6>
                                <div class="sensor-value">
                                    <span id="light-value">--</span>
                                    <span class="unit">lux</span>
                                </div>
                                <small class="text-muted" id="light-status">--</small>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motion Detection Card -->
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card status-card motion-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title text-muted">Motion Detection</h6>
                                <div class="sensor-value">
                                    <span id="motion-status" class="badge bg-danger">Not Detected</span>
                                </div>
                                <small class="text-muted">Person present</small>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-person"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Last Update Card -->
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card status-card update-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title text-muted">System Status</h6>
                                <div class="sensor-value">
                                    <span id="system-status" class="badge bg-success">Active</span>
                                </div>
                                <small class="text-muted" id="reading-count">Readings: 0</small>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-cogs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Control Row -->
        <div class="row mb-4">
            <div class="col-12">
                <h5 class="mb-3">Device Status</h5>
            </div>

            <!-- Fan Card -->
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card device-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Fan</h6>
                                <p class="text-muted mb-0">Cooling System</p>
                            </div>
                            <div class="device-status" id="fan-status">
                                <i class="fas fa-fan"></i>
                                <div class="status-indicator" id="fan-indicator"></div>
                            </div>
                        </div>
                        <div class="device-bar mt-3">
                            <div class="bar-label">Temperature Control</div>
                            <div class="bar">
                                <div class="bar-fill" id="fan-bar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lamp Card -->
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card device-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Lamp</h6>
                                <p class="text-muted mb-0">Lighting System</p>
                            </div>
                            <div class="device-status" id="lamp-status">
                                <i class="fas fa-lamp"></i>
                                <div class="status-indicator" id="lamp-indicator"></div>
                            </div>
                        </div>
                        <div class="device-bar mt-3">
                            <div class="bar-label">Light Control</div>
                            <div class="bar">
                                <div class="bar-fill" id="lamp-bar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Music Card -->
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card device-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Music</h6>
                                <p class="text-muted mb-0">Audio System</p>
                            </div>
                            <div class="device-status" id="music-status">
                                <i class="fas fa-music"></i>
                                <div class="status-indicator" id="music-indicator"></div>
                            </div>
                        </div>
                        <div class="device-bar mt-3">
                            <div class="bar-label">Motion Based</div>
                            <div class="bar">
                                <div class="bar-fill" id="music-bar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-chart-line"></i> Temperature & Humidity Trend</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="tempChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Light Level Trend</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="lightChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Logs Row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-history"></i> Device Activity Log</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover" id="activity-log">
                                <thead class="table-light">
                                    <tr>
                                        <th>Time</th>
                                        <th>Device</th>
                                        <th>Action</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Loading data...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/dashboard.js"></script>
</body>
</html>
