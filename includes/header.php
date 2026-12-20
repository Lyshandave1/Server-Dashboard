<header class="header">
  <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Menu">
    <i class="fas fa-bars"></i>
  </button>
  
  <div class="search-box">
    <i class="fas fa-search"></i>
    <input type="text" placeholder="Search resources...">
  </div>
  
  <div class="header-right">
    <div class="session-info" id="sessionTag" title="Click to regenerate ID">
      <span>ID: <span id="securityID"><?= APP_SEC_ID ?></span></span>
    </div>
    <button id="refreshBtn" class="action-btn" aria-label="Refresh Data">
      <i class="fas fa-sync-alt"></i>
    </button>
  </div>
</header>
