<div id="tab-dashboard" class="tab-content active">
  <div class="dashboard-grid">
    <!-- CPU Card -->
    <section class="card glass animate-in" id="cpu-section">
      <div class="card-head">
        <div class="title-group">
          <span class="badge orange">Real-time</span>
          <h2>CPU Performance</h2>
        </div>
        <div class="icon-box orange"><i class="fas fa-microchip"></i></div>
      </div>
      <div class="card-body">
        <div class="value-display">
          <span class="main-value" id="cpuValue">0%</span>
          <span class="sub-label">Average system load</span>
        </div>
        <div class="progress-track">
          <div class="progress-bar orange" id="cpuBar" style="width:0%"></div>
        </div>
        <div class="mini-stats">
          <div class="m-stat"><span>Cores</span><strong id="cpuCoreVal">-- Cores</strong></div>
          <div class="m-stat"><span>Temp</span><strong id="cpuTemp">--°C</strong></div>
          <div class="m-stat"><span>Clock</span><strong id="cpuClockVal">-- GHz</strong></div>
        </div>
      </div>
    </section>

    <!-- Memory Card -->
    <section class="card glass animate-in" style="animation-delay: 0.1s">
      <div class="card-head">
        <div class="title-group">
          <span class="badge green">RAM Health</span>
          <h2>Memory Usage</h2>
        </div>
        <div class="icon-box green"><i class="fas fa-memory"></i></div>
      </div>
      <div class="card-body">
        <div class="value-display">
          <span class="main-value" id="memValue">0.0 GB</span>
          <span class="sub-label">of <span id="memTotal">--</span> GB Capacity</span>
        </div>
        <div class="progress-track">
          <div class="progress-bar green" id="memBar" style="width:0%"></div>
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
          <span class="badge red">SSD Status</span>
          <h2>Storage Health</h2>
        </div>
        <div class="icon-box red"><i class="fas fa-hdd"></i></div>
      </div>
      <div class="card-body">
        <div class="value-display">
          <span class="main-value" id="diskValue">--%</span>
          <span class="sub-label">System Partition Usage</span>
        </div>
        <div class="progress-track">
          <div class="progress-bar red" id="diskBar" style="width:0%"></div>
        </div>
        <div class="mini-stats">
          <div class="m-stat"><span>Read</span><strong>Active</strong></div>
          <div class="m-stat"><span>Write</span><strong>Active</strong></div>
        </div>
      </div>
    </section>

    <!-- History Chart (Full Width) -->
    <section class="card glass full-width animate-in" style="animation-delay: 0.3s">
      <div class="card-head">
        <div class="title-group">
          <h2><i class="fas fa-chart-area"></i> Global Performance History</h2>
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

    <!-- Network Card -->
    <section class="card glass animate-in" style="animation-delay: 0.4s">
      <div class="card-head">
        <div class="title-group">
          <span class="badge blue">Throughput</span>
          <h2>Network Traffic</h2>
        </div>
        <div class="icon-box blue"><i class="fas fa-network-wired"></i></div>
      </div>
      <div class="card-body">
        <div class="chart-wrapper">
          <canvas id="netChart"></canvas>
        </div>
        <div class="mini-stats">
          <div class="m-stat"><span>Down</span><strong id="netDown" style="color:var(--success)">-- MB/s</strong></div>
          <div class="m-stat"><span>Up</span><strong id="netUp" style="color:var(--primary)">-- MB/s</strong></div>
        </div>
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
            ['Apache', 'Web Server', 'fa-server', 80],
            ['MySQL', 'Database', 'fa-database', 3306],
            ['SSH', 'Remote', 'fa-lock', 22],
            ['Redis', 'Cache', 'fa-bolt', 6379]
          ];
          foreach ($services as [$name, $desc, $icon, $port]):
            $status = checkStatus('127.0.0.1', $port) ? 'online' : 'offline';
          ?>
          <div class="service-item">
            <div class="service-icon"><i class="fas <?= $icon ?>"></i></div>
            <div class="service-details">
              <h4><?= htmlspecialchars($name) ?></h4>
              <p><?= htmlspecialchars($desc) ?> (Port <?= $port ?>)</p>
            </div>
            <div class="status-indicator <?= $status ?>"></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- System Health -->
    <section class="card glass animate-in" style="animation-delay: 0.6s">
      <div class="card-head">
        <div class="title-group">
          <h2>System Health</h2>
        </div>
        <div class="icon-box"><i class="fas fa-heartbeat"></i></div>
      </div>
      <div class="card-body">
        <div class="uptime-ring">
          <svg viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="45" class="bg"></circle>
            <circle cx="50" cy="50" r="45" class="fg" style="stroke-dasharray: 283; stroke-dashoffset: 0;"></circle>
          </svg>
          <div class="uptime-text">
            <span class="days" id="uptimeDays">--</span>
            <span class="label">Days Uptime</span>
          </div>
        </div>
        <div class="sys-info-grid">
          <div class="info-item"><span>Processes</span><strong id="procCount">--</strong></div>
          <div class="info-item"><span>Security</span><strong style="color:var(--success)">V-HIGH</strong></div>
        </div>
      </div>
    </section>
  </div>
</div>
