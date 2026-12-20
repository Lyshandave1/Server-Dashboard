<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="logo">
      <div class="logo-icon"><i class="fas fa-shield-virus"></i></div>
      <div class="logo-text">
        <h1><?= APP_NAME ?></h1>
        <span>ULTRA <?= APP_VERSION ?></span>
      </div>
    </div>
  </div>
  
  <ul class="nav-menu">
    <li class="nav-item"><a href="#" class="nav-link active" data-tab="dashboard"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
    <li class="nav-item"><a href="#" class="nav-link" data-tab="servers"><i class="fas fa-server"></i> <span>Servers</span></a></li>
    <li class="nav-item"><a href="#" class="nav-link" data-tab="analytics"><i class="fas fa-chart-line"></i> <span>Analytics</span></a></li>
    <li class="nav-item"><a href="#" class="nav-link" data-tab="security"><i class="fas fa-shield-alt"></i> <span>Security</span></a></li>
    <li class="nav-item"><a href="#" class="nav-link" data-tab="settings"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
  </ul>
  
  <div class="sidebar-footer">
    <div class="user-profile" id="userProfile">
      <div class="avatar"><i class="fas fa-user-shield"></i></div>
      <div class="user-info">
        <span class="user-name">Admin User</span>
        <span class="user-role">Super Administrator</span>
      </div>
      <div class="user-dropdown" id="userDropdown">
        <a href="#" class="dropdown-item" data-tab="settings"><i class="fas fa-cog"></i> Settings</a>
        <a href="?logout=1" class="dropdown-item logout"><i class="fas fa-power-off"></i> Logout</a>
      </div>
    </div>
  </div>
</aside>
