/* ServerMonitor Ultra — main.js */
'use strict';

// ── State & Config ──────────────────────────────────────────────────
const CONFIG = {
  cpuHistoryLimit: 50,
  netHistoryLimit: 30,
  updateInterval: 1500,
  colors: {
    primary: '#0ea5e9',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444'
  }
};

let state = {
  cpuHistory: Array.from({ length: CONFIG.cpuHistoryLimit }, () => 20 + Math.random() * 40),
  netHistory: Array.from({ length: CONFIG.netHistoryLimit }, () => 1 + Math.random() * 2),
  uptime: 45.8
};

const cpuCanvas = document.getElementById('cpuChart');
const netCanvas = document.getElementById('netChart');
const cpuCtx    = cpuCanvas.getContext('2d');
const netCtx    = netCanvas.getContext('2d');

// ── Initialization ──────────────────────────────────────────────────
function init() {
  resizeAll();
  window.addEventListener('resize', resizeAll);
  
  // Start simulation loop
  setInterval(updateMetrics, CONFIG.updateInterval);
  updateMetrics(); // Initial run
  
  console.log('ServerMonitor Ultra Engine: Active');
}

function resizeAll() {
  const dpr = window.devicePixelRatio || 1;
  [cpuCanvas, netCanvas].forEach(c => {
    const rect = c.parentElement.getBoundingClientRect();
    c.width = rect.width * dpr;
    c.height = rect.height * dpr;
    c.style.width = `${rect.width}px`;
    c.style.height = `${rect.height}px`;
  });
  renderAllCharts();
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
  grad.addColorStop(0, 'rgba(14, 165, 233, 0.2)');
  grad.addColorStop(1, 'rgba(14, 165, 233, 0)');

  cpuCtx.beginPath();
  cpuCtx.moveTo(0, sh);
  state.cpuHistory.forEach((v, i) => cpuCtx.lineTo(i * step, sh - (v / 100) * sh * 0.8));
  cpuCtx.lineTo(sw, sh);
  cpuCtx.closePath();
  cpuCtx.fillStyle = grad;
  cpuCtx.fill();

  // Line
  cpuCtx.beginPath();
  cpuCtx.strokeStyle = CONFIG.colors.primary;
  cpuCtx.lineWidth   = 3;
  cpuCtx.lineJoin    = 'round';
  state.cpuHistory.forEach((v, i) => {
    const x = i * step, y = sh - (v / 100) * sh * 0.8;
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

  const grad = netCtx.createLinearGradient(0, 0, 0, sh);
  grad.addColorStop(0, 'rgba(16, 185, 129, 0.15)');
  grad.addColorStop(1, 'rgba(16, 185, 129, 0)');

  netCtx.beginPath();
  netCtx.moveTo(0, sh);
  state.netHistory.forEach((v, i) => netCtx.lineTo(i * step, sh - (v / max) * sh * 0.7));
  netCtx.lineTo(sw, sh);
  netCtx.closePath();
  netCtx.fillStyle = grad;
  netCtx.fill();

  netCtx.beginPath();
  netCtx.strokeStyle = CONFIG.colors.success;
  netCtx.lineWidth   = 2.5;
  state.netHistory.forEach((v, i) => {
    const x = i * step, y = sh - (v / max) * sh * 0.7;
    i === 0 ? netCtx.moveTo(x, y) : netCtx.lineTo(x, y);
  });
  netCtx.stroke();
}

function updateUptimeRing() {
  const fg = document.querySelector('.uptime-ring .fg');
  if (!fg) return;
  
  const radius = 45;
  const circumference = 2 * Math.PI * radius;
  const percent = 99.9; // Fixed for demo, or simulate
  const offset = circumference - (percent / 100) * circumference;
  
  fg.style.strokeDasharray = `${circumference} ${circumference}`;
  fg.style.strokeDashoffset = offset;
}

// ── Metrics Simulation ──────────────────────────────────────────────
function updateMetrics() {
  // CPU Simulation
  const cpu = Math.floor(15 + Math.random() * 45);
  state.cpuHistory.shift();
  state.cpuHistory.push(cpu);
  
  document.getElementById('cpuValue').textContent = cpu + '%';
  const cpuBar = document.getElementById('cpuBar');
  cpuBar.style.width = cpu + '%';
  
  // Color shifting for CPU bar
  if (cpu > 80) cpuBar.style.background = CONFIG.colors.danger;
  else if (cpu > 60) cpuBar.style.background = CONFIG.colors.warning;
  else cpuBar.style.background = `linear-gradient(to right, ${CONFIG.colors.warning}, #fbbf24)`;

  // Memory Simulation
  const mem = (6 + Math.random() * 2.5).toFixed(1);
  document.getElementById('memValue').textContent = mem + ' GB';
  document.getElementById('memBar').style.width = ((+mem / 16) * 100).toFixed(0) + '%';
  document.getElementById('memFree').textContent = (16 - mem).toFixed(1) + ' GB';

  // Network Simulation
  const down = (0.8 + Math.random() * 3.5).toFixed(1);
  const up = (0.2 + Math.random() * 1.2).toFixed(1);
  document.getElementById('netDown').textContent = down + ' MB/s';
  document.getElementById('netUp').textContent = up + ' MB/s';
  
  state.netHistory.shift();
  state.netHistory.push(+down + (+up));

  // Misc
  state.uptime += 0.0001;
  document.getElementById('uptimeDays').textContent = Math.floor(state.uptime);
  document.getElementById('procCount').textContent = 140 + Math.floor(Math.random() * 10);

  renderAllCharts();
}

init();
