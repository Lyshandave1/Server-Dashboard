<div id="tab-settings" class="tab-content">
  <div class="card glass animate-in">
    <div class="card-head">
      <div class="title-group">
        <h2>Global Settings</h2>
      </div>
    </div>
    <div class="card-body">
      <p style="color:var(--text-muted); margin-bottom: 20px;">Manage dashboard preferences and sync intervals.</p>
      
      <div class="services-list">
        <div class="service-item" style="justify-content:space-between">
          <div class="service-details">
            <h4>Dark Mode</h4>
            <p>Enable premium interface themes</p>
          </div>
          <label class="switch">
            <input type="checkbox" id="darkModeToggle" checked>
            <span class="slider round"></span>
          </label>
        </div>
        
        <div class="service-item" style="justify-content:space-between">
          <div class="service-details">
            <h4>Real-time Polling</h4>
            <p>Update interval: <span id="currentInterval">1200</span>ms</p>
          </div>
          <label class="switch">
            <input type="checkbox" id="pollingToggle" checked>
            <span class="slider round"></span>
          </label>
        </div>

        <div class="service-item" style="justify-content:space-between">
          <div class="service-details">
            <h4>Advanced Animations</h4>
            <p>GPU accelerated transitions</p>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="slider round"></span>
          </label>
        </div>
      </div>
    </div>
  </div>
</div>
