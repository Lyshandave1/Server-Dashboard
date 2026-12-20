<div id="tab-security" class="tab-content">
  <div class="card glass animate-in">
    <div class="card-head">
      <div class="title-group">
        <h2>Security Audit Log</h2>
      </div>
    </div>
    <div class="card-body">
      <p style="color:var(--text-muted); margin-bottom: 20px;">Review recent security events and system access attempts.</p>
      
      <div class="services-list">
        <?php foreach (getSecurityLogs() as $log): ?>
        <div class="service-item">
          <div class="service-icon" style="color:var(--<?= $log['type'] === 'warning' ? 'danger' : ($log['type'] === 'success' ? 'success' : 'primary') ?>)">
            <i class="fas <?= $log['type'] === 'warning' ? 'fa-exclamation-triangle' : ($log['type'] === 'success' ? 'fa-user-shield' : 'fa-info-circle') ?>"></i>
          </div>
          <div class="service-details">
            <h4><?= htmlspecialchars($log['title']) ?></h4>
            <p><?= htmlspecialchars($log['desc']) ?></p>
          </div>
          <span style="font-size:0.7rem; color:var(--text-dim); margin-left: auto;"><?= $log['time'] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
