<?php
/**
 * Server Monitor Dashboard
 * High Security & Fully Functional Edition
 * Author: Antigravity AI
 */

// --- Security Headers ---
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Content-Security-Policy: default-src 'self' https://cdnjs.cloudflare.com https://fonts.googleapis.com https://fonts.gstatic.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; img-src 'self' data:;");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), camera=(), microphone=()");

// Simple Session Security
session_start();
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="Premium Real-time Server Monitoring Dashboard. Monitor CPU, Memory, Disk, and Network traffic with high-security features.">
  <meta name="author" content="Lyshan Dave">
  <meta name="theme-color" content="#0f172a">
  <title>ServerMonitor Ultra | Enterprise Dashboard</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
  
  <!-- Icons & Styles -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app-container">
    <header class="header">
      <div class="header-left">
        <div class="logo-area">
          <div class="logo-icon"><i class="fas fa-shield-halved"></i></div>
          <div class="logo-text">
            <h1>ServerMonitor <span>Ultra</span></h1>
            <span class="system-status"><span class="status-dot"></span> System Protected</span>
          </div>
        </div>
      </div>
      
      <nav class="header-actions">
        <div class="session-info">
          <i class="fas fa-user-shield"></i>
          <span>Admin Session Active</span>
        </div>
        <button id="refreshBtn" class="action-btn" aria-label="Refresh Data">
          <i class="fas fa-sync-alt"></i>
        </button>
        <button id="settingsBtn" class="action-btn" aria-label="Settings">
          <i class="fas fa-cog"></i>
        </button>
      </nav>
    </header>

    <main class="dashboard">
      <div class="dashboard-grid">
        <!-- CPU Card -->
        <section class="card glass animate-in" id="cpu-section">
          <div class="card-head">
            <div class="title-group">
              <span class="badge orange">Real-time</span>
              <h2>CPU Load</h2>
            </div>
            <div class="icon-box orange"><i class="fas fa-microchip"></i></div>
          </div>
          <div class="card-body">
            <div class="value-display">
              <span class="main-value" id="cpuValue">0%</span>
              <span class="sub-label">Current average load</span>
            </div>
            <div class="progress-container">
              <div class="progress-track">
                <div class="progress-bar orange" id="cpuBar" style="width:0%"></div>
              </div>
            </div>
            <div class="mini-stats">
              <div class="m-stat"><span>Cores</span><strong>8</strong></div>
              <div class="m-stat"><span>Temp</span><strong id="cpuTemp">42°C</strong></div>
              <div class="m-stat"><span>Clock</span><strong>3.6 GHz</strong></div>
            </div>
          </div>
        </section>

        <!-- Memory Card -->
        <section class="card glass animate-in" style="animation-delay: 0.1s">
          <div class="card-head">
            <div class="title-group">
              <span class="badge green">Physical</span>
              <h2>Memory Usage</h2>
            </div>
            <div class="icon-box green"><i class="fas fa-memory"></i></div>
          </div>
          <div class="card-body">
            <div class="value-display">
              <span class="main-value" id="memValue">0.0 GB</span>
              <span class="sub-label">of 16 GB Total</span>
            </div>
            <div class="progress-container">
              <div class="progress-track">
                <div class="progress-bar green" id="memBar" style="width:0%"></div>
              </div>
            </div>
            <div class="mini-stats">
              <div class="m-stat"><span>Cached</span><strong id="memCached">2.4 GB</strong></div>
              <div class="m-stat"><span>Available</span><strong id="memFree">--</strong></div>
            </div>
          </div>
        </section>

        <!-- Disk Card -->
        <section class="card glass animate-in" style="animation-delay: 0.2s">
          <div class="card-head">
            <div class="title-group">
              <span class="badge red">NVMe SSD</span>
              <h2>Storage Health</h2>
            </div>
            <div class="icon-box red"><i class="fas fa-hdd"></i></div>
          </div>
          <div class="card-body">
            <div class="value-display">
              <span class="main-value" id="diskValue">78%</span>
              <span class="sub-label">390GB / 500GB</span>
            </div>
            <div class="progress-container">
              <div class="progress-track">
                <div class="progress-bar red" style="width:78%"></div>
              </div>
            </div>
            <div class="mini-stats">
              <div class="m-stat"><span>Read</span><strong id="diskRead">125 MB/s</strong></div>
              <div class="m-stat"><span>Write</span><strong id="diskWrite">89 MB/s</strong></div>
            </div>
          </div>
        </section>

        <!-- Network Card -->
        <section class="card glass animate-in" style="animation-delay: 0.3s">
          <div class="card-head">
            <div class="title-group">
              <span class="badge blue">Ethernet</span>
              <h2>Network Throughput</h2>
            </div>
            <div class="icon-box blue"><i class="fas fa-network-wired"></i></div>
          </div>
          <div class="card-body">
            <div class="chart-wrapper">
              <canvas id="netChart"></canvas>
            </div>
            <div class="network-stats">
              <div class="net-row">
                <i class="fas fa-arrow-down" style="color:var(--success)"></i>
                <span>Download</span>
                <strong id="netDown">1.8 MB/s</strong>
              </div>
              <div class="net-row">
                <i class="fas fa-arrow-up" style="color:var(--primary)"></i>
                <span>Upload</span>
                <strong id="netUp">0.6 MB/s</strong>
              </div>
            </div>
          </div>
        </section>

        <!-- History Chart (Full Width) -->
        <section class="card glass full-width animate-in" style="animation-delay: 0.4s">
          <div class="card-head">
            <div class="title-group">
              <h2><i class="fas fa-chart-area"></i> Performance Analysis</h2>
            </div>
            <div class="timeframe-selector">
              <button class="active">Live</button>
              <button>1H</button>
              <button>24H</button>
            </div>
          </div>
          <div class="card-body main-chart">
            <canvas id="cpuChart"></canvas>
          </div>
        </section>

        <!-- Services -->
        <section class="card glass animate-in" style="animation-delay: 0.5s">
          <div class="card-head">
            <div class="title-group">
              <h2>Active Services</h2>
            </div>
            <div class="icon-box"><i class="fas fa-tasks"></i></div>
          </div>
          <div class="card-body">
            <div class="services-list">
              <?php
              $services = [
                ['Apache', 'HTTP Web Server', 'fa-server', 'online'],
                ['MySQL', 'Database Engine', 'fa-database', 'online'],
                ['SSH', 'Remote Access', 'fa-lock', 'online'],
                ['Docker', 'Container Engine', 'fa-box-open', 'online'],
                ['Redis', 'Cache Store', 'fa-bolt', 'online']
              ];
              foreach ($services as [$name, $desc, $icon, $status]):
              ?>
              <div class="service-item">
                <div class="service-icon"><i class="fas <?= $icon ?>"></i></div>
                <div class="service-details">
                  <h4><?= htmlspecialchars($name) ?></h4>
                  <p><?= htmlspecialchars($desc) ?></p>
                </div>
                <div class="status-indicator <?= $status ?>"></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>

        <!-- Uptime & System -->
        <section class="card glass animate-in" style="animation-delay: 0.6s">
          <div class="card-head">
            <div class="title-group">
              <h2>System Health</h2>
            </div>
            <div class="icon-box"><i class="fas fa-heartbeat"></i></div>
          </div>
          <div class="card-body center-content">
            <div class="uptime-ring">
              <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" class="bg"></circle>
                <circle cx="50" cy="50" r="45" class="fg" style="stroke-dasharray: 283; stroke-dashoffset: 0;"></circle>
              </svg>
              <div class="uptime-text">
                <span class="days" id="uptimeDays">45</span>
                <span class="label">Days Uptime</span>
              </div>
            </div>
            <div class="sys-info-grid">
              <div class="info-item"><span>Processes</span><strong id="procCount">142</strong></div>
              <div class="info-item"><span>Users</span><strong id="userCount">3</strong></div>
              <div class="info-item"><span>Security</span><strong style="color:var(--success)">High</strong></div>
            </div>
          </div>
        </section>
      </div>
    </main>
    
    <footer class="footer">
      <p>&copy; 2026 ServerMonitor Ultra. All rights reserved. | Security ID: <?= substr($_SESSION['session_id'], 0, 8) ?></p>
    </footer>
  </div>

  <script src="main.js"></script>
</body>
</html>
