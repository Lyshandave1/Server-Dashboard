<div id="tab-servers" class="tab-content">
  <div class="card glass animate-in">
    <div class="card-head">
      <div class="title-group">
        <h2>Server Infrastructure</h2>
      </div>
    </div>
    <div class="card-body">
      <p style="color:var(--text-muted); margin-bottom: 20px;">Monitor and manage your connected server clusters.</p>
      
      <div class="services-list">
        <?php
        $nodes = [
          ['Production Node', '127.0.0.1', 80],
          ['DB Node Cluster', '127.0.0.1', 3306],
          ['Cache Cluster', '127.0.0.1', 6379]
        ];
        foreach ($nodes as [$name, $ip, $port]):
          $online = checkStatus($ip, $port);
        ?>
        <div class="service-item">
          <div class="service-icon"><i class="fas fa-server"></i></div>
          <div class="service-details">
            <h4><?= htmlspecialchars($name) ?></h4>
            <p><?= $ip ?> - <?= $online ? 'Active' : 'Connection Timeout' ?></p>
          </div>
          <div class="status-indicator <?= $online ? 'online' : 'offline' ?>"></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
