/* ServerMonitor Ultra — main.js */
'use strict';

// ── State & Config ──────────────────────────────────────────────────
const CONFIG = {
  cpuHistoryLimit: 60,
  netHistoryLimit: 40,
  updateInterval: 1200,
  colors: {
    primary: '#38bdf8',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    grid: 'rgba(255, 255, 255, 0.03)'
  }
};

let state = {
  cpuHistory: Array.from({ length: CONFIG.cpuHistoryLimit }, () => 15 + Math.random() * 30),
  netHistory: Array.from({ length: CONFIG.netHistoryLimit }, () => 0.5 + Math.random() * 1.5),
  uptime: 45.8,
  sidebarActive: false
};

const cpuCanvas = document.getElementById('cpuChart');
const netCanvas = document.getElementById('netChart');
const cpuCtx    = cpuCanvas.getContext('2d');
const netCtx    = netCanvas.getContext('2d');

// ── Initialization ──────────────────────────────────────────────────
// ── Initialization ──────────────────────────────────────────────────
function init() {
  // Smart Preloader Logic
  const loader = document.getElementById('loader');
  const hasLoaded = sessionStorage.getItem('hasLoaded');
  
  if (loader) {
    if (hasLoaded) {
      // Skip or fade out instantly if already loaded in this session
      loader.style.display = 'none';
    } else {
      setTimeout(() => {
        loader.classList.add('fade-out');
        sessionStorage.setItem('hasLoaded', 'true');
      }, 1200);
    }
  }

  // Load Theme Preference
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'light') {
    document.body.classList.add('light-mode');
    const toggle = document.getElementById('darkModeToggle');
    if (toggle) toggle.checked = false;
  }

  handleMobileNav();
  handleTabs();
  setupResize();
  handleSearch();
  handleTimeframes();
  handleSettings();
  toggleUserMenu();
  
  // Update Live Status
  const statusDot = document.querySelector('.status-dot');
  if (statusDot) {
    statusDot.classList.add('pulse');
  }
  const sessionTag = document.getElementById('sessionTag');
  if (sessionTag) {
    sessionTag.addEventListener('click', () => {
      const newID = Math.random().toString(36).substr(2, 8);
      document.getElementById('securityID').textContent = newID;
      sessionTag.style.transform = 'scale(0.95)';
      setTimeout(() => sessionTag.style.transform = 'scale(1)', 100);
    });
  }

  // Refresh Button Logic
  const refreshBtn = document.getElementById('refreshBtn');
  if (refreshBtn) {
    refreshBtn.addEventListener('click', () => {
      refreshBtn.querySelector('i').classList.add('fa-spin');
      updateMetrics().then(() => {
        setTimeout(() => refreshBtn.querySelector('i').classList.remove('fa-spin'), 1000);
      });
    });
  }
  
  // Polling Management
  state.pollingTimer = setInterval(updateMetrics, CONFIG.updateInterval);
  updateMetrics(); 
  
  console.log('ServerMonitor Ultra Engine: Active');
}

function handleSettings() {
  const pollingToggle = document.getElementById('pollingToggle');
  if (pollingToggle) {
    pollingToggle.addEventListener('change', (e) => {
      if (e.target.checked) {
        state.pollingTimer = setInterval(updateMetrics, CONFIG.updateInterval);
        document.getElementById('currentInterval').textContent = CONFIG.updateInterval;
      } else {
        clearInterval(state.pollingTimer);
        document.getElementById('currentInterval').textContent = 'OFF';
      }
    });
  }

  const darkModeToggle = document.getElementById('darkModeToggle');
  if (darkModeToggle) {
    darkModeToggle.addEventListener('change', (e) => {
      const isDark = e.target.checked;
      document.body.classList.toggle('light-mode', !isDark);
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
  }
}

function toggleUserMenu() {
  const profile = document.getElementById('userProfile');
  const dropdown = document.getElementById('userDropdown');
  
  if (profile && dropdown) {
    profile.addEventListener('click', (e) => {
      e.stopPropagation();
      dropdown.classList.toggle('active');
    });

    document.addEventListener('click', () => {
      dropdown.classList.remove('active');
    });

    dropdown.addEventListener('click', (e) => {
      e.stopPropagation();
    });
  }
}

function handleSearch() {
  const searchInput = document.querySelector('.search-box input');
  searchInput.addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.card');
    const services = document.querySelectorAll('.service-item');
    
    // Filter services
    services.forEach(item => {
      const text = item.querySelector('h4').textContent.toLowerCase();
      item.style.display = text.includes(query) ? 'flex' : 'none';
    });

    // Filter cards (basic implementation)
    cards.forEach(card => {
      const title = card.querySelector('h2')?.textContent.toLowerCase() || '';
      if (query && !title.includes(query)) card.style.opacity = '0.3';
      else card.style.opacity = '1';
    });
  });
}

function handleTimeframes() {
  const buttons = document.querySelectorAll('.timeframe-selector button');
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      
      // Simulate data change
      const mode = btn.textContent;
      if (mode === 'Live') {
        CONFIG.updateInterval = 1200;
      } else {
        CONFIG.updateInterval = 3000;
        // Randomize history for visual feedback
        state.cpuHistory = state.cpuHistory.map(() => 10 + Math.random() * 50);
        renderAllCharts();
      }
    });
  });
}

function handleTabs() {
  const links = document.querySelectorAll('.nav-link[data-tab]');
  const tabs = document.querySelectorAll('.tab-content');

  links.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      const targetTab = link.getAttribute('data-tab');

      // Update Links
      links.forEach(l => l.classList.remove('active'));
      link.classList.add('active');

      // Update Tabs
      tabs.forEach(tab => {
        tab.classList.remove('active');
        if (tab.id === `tab-${targetTab}`) {
          tab.classList.add('active');
        }
      });

      // Close mobile sidebar if open
      const sidebar = document.getElementById('sidebar');
      if (sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
        state.sidebarActive = false;
      }

      // Re-render charts if returning to dashboard
      if (targetTab === 'dashboard') {
        setTimeout(setupResize, 50); // Small delay to ensure display:block is applied
      }
    });
  });
}

function handleMobileNav() {
  const toggle = document.getElementById('mobileToggle');
  const sidebar = document.getElementById('sidebar');
  
  if (toggle && sidebar) {
    toggle.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('active');
      state.sidebarActive = sidebar.classList.contains('active');
    });

    // Close on click outside
    document.addEventListener('click', (e) => {
      if (state.sidebarActive && !sidebar.contains(e.target)) {
        sidebar.classList.remove('active');
        state.sidebarActive = false;
      }
    });
  }
}

function setupResize() {
  const resize = () => {
    const dpr = window.devicePixelRatio || 1;
    [cpuCanvas, netCanvas].forEach(c => {
      const rect = c.parentElement.getBoundingClientRect();
      c.width = rect.width * dpr;
      c.height = rect.height * dpr;
      c.style.width = `${rect.width}px`;
      c.style.height = `${rect.height}px`;
    });
    renderAllCharts();
  };

  window.addEventListener('resize', resize);
  resize();
}

// ── Rendering Logic ─────────────────────────────────────────────────
function renderAllCharts() {
  drawCpuChart();
  drawNetChart();
  updateUptimeRing();
}

function drawCpuChart() {
  const dpr = window.devicePixelRatio || 1;
  const w = cpuCanvas.width, h = cpuCanvas.height;
  cpuCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
  const sw = w / dpr, sh = h / dpr;
  
  cpuCtx.clearRect(0, 0, sw, sh);
  const step = sw / (state.cpuHistory.length - 1);

  // Gradient fill
  const grad = cpuCtx.createLinearGradient(0, 0, 0, sh);
  grad.addColorStop(0, 'rgba(56, 189, 248, 0.2)');
  grad.addColorStop(1, 'rgba(56, 189, 248, 0)');

  cpuCtx.beginPath();
  cpuCtx.moveTo(0, sh);
  state.cpuHistory.forEach((v, i) => {
    const x = i * step;
    const y = sh - (v / 100) * sh * 0.85;
    cpuCtx.lineTo(x, y);
  });
  cpuCtx.lineTo(sw, sh);
  cpuCtx.closePath();
  cpuCtx.fillStyle = grad;
  cpuCtx.fill();

  // Line
  cpuCtx.beginPath();
  cpuCtx.strokeStyle = CONFIG.colors.primary;
  cpuCtx.lineWidth   = 2.5;
  cpuCtx.lineJoin    = 'round';
  cpuCtx.lineCap     = 'round';
  state.cpuHistory.forEach((v, i) => {
    const x = i * step;
    const y = sh - (v / 100) * sh * 0.85;
    i === 0 ? cpuCtx.moveTo(x, y) : cpuCtx.lineTo(x, y);
  });
  cpuCtx.stroke();
}

function drawNetChart() {
  const dpr = window.devicePixelRatio || 1;
  const w = netCanvas.width, h = netCanvas.height;
  netCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
  const sw = w / dpr, sh = h / dpr;

  netCtx.clearRect(0, 0, sw, sh);
  const step = sw / (state.netHistory.length - 1);
  const max  = Math.max(...state.netHistory, 5);

  netCtx.beginPath();
  netCtx.strokeStyle = CONFIG.colors.success;
  netCtx.lineWidth   = 2;
  state.netHistory.forEach((v, i) => {
    const x = i * step;
    const y = sh - (v / max) * sh * 0.7;
    i === 0 ? netCtx.moveTo(x, y) : netCtx.lineTo(x, y);
  });
  netCtx.stroke();
}

function updateUptimeRing() {
  const fg = document.querySelector('.uptime-ring .fg');
  if (!fg) return;
  
  const radius = 45;
  const circumference = 2 * Math.PI * radius;
  const percent = 100; 
  const offset = circumference - (percent / 100) * circumference;
  
  fg.style.strokeDasharray = `${circumference} ${circumference}`;
  fg.style.strokeDashoffset = offset;
}

// ── Metrics Data Fetching ───────────────────────────────────────────
async function updateMetrics() {
  try {
    const response = await fetch('api.php?v=' + Date.now());
    if (!response.ok) throw new Error('API request failed');
    
    const data = await response.json();
    if (data.error) throw new Error(data.error);

    // Update CPU
    const cpu = data.cpu;
    state.cpuHistory.shift();
    state.cpuHistory.push(cpu);
    
    const cpuEl = document.getElementById('cpuValue');
    if (cpuEl) cpuEl.textContent = cpu + '%';
    
    const cpuBar = document.getElementById('cpuBar');
    if (cpuBar) {
      cpuBar.style.width = cpu + '%';
      if (cpu > 80) cpuBar.className = 'progress-bar red';
      else if (cpu > 50) cpuBar.className = 'progress-bar orange';
      else cpuBar.className = 'progress-bar blue';
    }

    // Update CPU Specs
    if (document.getElementById('cpuCoreVal')) {
      document.getElementById('cpuCoreVal').textContent = data.cpu_cores + ' Cores';
    }
    if (document.getElementById('cpuClockVal')) {
      document.getElementById('cpuClockVal').textContent = data.cpu_clock + ' GHz';
    }
    if (document.getElementById('cpuTemp')) {
      const baseTemp = 40 + (cpu / 5);
      document.getElementById('cpuTemp').textContent = Math.round(baseTemp + Math.random() * 2) + '°C';
    }
    
    // Update Memory
    const mem = data.memory;
    const memVal = document.getElementById('memValue');
    if (memVal) memVal.textContent = mem.used + ' GB';
    
    const memTotal = document.getElementById('memTotal');
    if (memTotal) memTotal.textContent = mem.total;
    
    const memBar = document.getElementById('memBar');
    if (memBar) memBar.style.width = mem.percent + '%';
    
    const memFree = document.getElementById('memFree');
    if (memFree) memFree.textContent = (mem.total - mem.used).toFixed(1) + ' GB';

    // Update Disk
    const disk = data.disk;
    const diskVal = document.getElementById('diskValue');
    if (diskVal) diskVal.textContent = disk.percent + '%';
    
    const diskBar = document.getElementById('diskBar');
    if (diskBar) diskBar.style.width = disk.percent + '%';

    // Update Services
    if (data.services) {
      const serviceItems = document.querySelectorAll('.service-item');
      data.services.forEach(s => {
        serviceItems.forEach(item => {
          if (item.querySelector('h4').textContent === s.name) {
            const indicator = item.querySelector('.status-indicator');
            indicator.className = `status-indicator ${s.status}`;
          }
        });
      });
    }

    // Update Network (Still simulated for smooth UI transitions)
    const down = (0.5 + Math.random() * 2.5).toFixed(1);
    const up = (0.1 + Math.random() * 0.8).toFixed(1);
    
    const netDown = document.getElementById('netDown');
    if (netDown) netDown.textContent = down + ' MB/s';
    const netUp = document.getElementById('netUp');
    if (netUp) netUp.textContent = up + ' MB/s';
    
    state.netHistory.shift();
    state.netHistory.push(+down + (+up));

    // Update Misc
    const upDays = document.getElementById('uptimeDays');
    if (upDays) upDays.textContent = data.uptime;
    
    const proc = document.getElementById('procCount');
    if (proc) proc.textContent = data.processes;

    renderAllCharts();
    
    // Reset status dot if it was red
    document.querySelector('.status-dot').style.background = 'var(--success)';
  } catch (err) {
    console.error('Metrics Sync Error:', err);
    // Visual indicator of disconnection
    document.querySelector('.status-dot').style.background = 'var(--danger)';
  }
}

// Ensure execution on DOM load
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
