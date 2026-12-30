// ============================================================================
// CYBER + GAMES HUD PORTFOLIO CLIENT SCRIPT
// ============================================================================

// ----------------------------------------------------------------------------
// 1. LIVE HUD CLOCK
// ----------------------------------------------------------------------------
function updateClock() {
  const clockEl = document.getElementById('hudClock');
  if (!clockEl) return;
  const now = new Date();
  clockEl.textContent = now.toTimeString().slice(0, 8);
}
setInterval(updateClock, 1000);
updateClock();

// ----------------------------------------------------------------------------
// 1.5 INTERACTIVE UNIT_ID CIPHER & DIAGNOSTIC CHIP
// ----------------------------------------------------------------------------
(function initUnitChip() {
  const badge = document.getElementById('unitIdBadge');
  const hexEl = document.getElementById('unitHexText');
  const diagEl = document.getElementById('unitDiagText');
  if (!badge || !hexEl || !diagEl) return;

  const baseHex = hexEl.textContent.trim();
  const diagnostics = ['SYNC 99.8%', 'CORE 36°C', 'SHIELD ON', 'PHP 8.2 OK'];
  let diagIdx = 0;

  function scrambleHex() {
    const chars = '0123456789ABCDEF';
    let ticks = 0;
    const timer = setInterval(() => {
      hexEl.textContent = '0x' + Array.from({ length: 4 }, () => chars[Math.floor(Math.random() * chars.length)]).join('');
      ticks += 1;
      if (ticks >= 7) {
        clearInterval(timer);
        hexEl.textContent = baseHex;
      }
    }, 35);
  }

  badge.addEventListener('mouseenter', scrambleHex);
  badge.addEventListener('click', () => {
    diagIdx = (diagIdx + 1) % diagnostics.length;
    diagEl.textContent = diagnostics[diagIdx];
    scrambleHex();
  });
})();

// ----------------------------------------------------------------------------
// 2. THEME SWITCHER (PERSISTENT ACROSS PAGES)
// ----------------------------------------------------------------------------
function applyTheme(theme) {
  if (!theme) return;
  document.body.setAttribute('data-theme', theme);
  document.querySelectorAll('[data-set-theme]').forEach((b) => {
    b.classList.toggle('active', b.getAttribute('data-set-theme') === theme);
  });
}

const savedTheme = localStorage.getItem('hud_theme');
if (savedTheme) applyTheme(savedTheme);

document.querySelectorAll('[data-set-theme]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const theme = btn.getAttribute('data-set-theme');
    localStorage.setItem('hud_theme', theme);
    applyTheme(theme);
  });
});

// ----------------------------------------------------------------------------
// 3. TACTICAL RADAR CANVAS ANIMATION
// ----------------------------------------------------------------------------
function initRadar() {
  const canvas = document.getElementById('radarCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const cx = canvas.width / 2;
  const cy = canvas.height / 2;
  const radius = canvas.width / 2 - 10;
  let angle = 0;

  const blips = [
    { r: 0.42, a: 0.8 },
    { r: 0.72, a: 2.3 },
    { r: 0.58, a: 4.1 },
    { r: 0.30, a: 5.2 }
  ];

  function draw() {
    const accent = getComputedStyle(document.body).getPropertyValue('--accent').trim() || '#00f0ff';
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    ctx.strokeStyle = accent;
    ctx.globalAlpha = 0.28;
    ctx.lineWidth = 1;
    [0.33, 0.66, 1].forEach((scale) => {
      ctx.beginPath();
      ctx.arc(cx, cy, radius * scale, 0, Math.PI * 2);
      ctx.stroke();
    });

    ctx.beginPath();
    ctx.moveTo(cx - radius, cy);
    ctx.lineTo(cx + radius, cy);
    ctx.moveTo(cx, cy - radius);
    ctx.lineTo(cx, cy + radius);
    ctx.stroke();

    ctx.globalAlpha = 0.22;
    ctx.fillStyle = accent;
    ctx.beginPath();
    ctx.moveTo(cx, cy);
    ctx.arc(cx, cy, radius, angle - 0.45, angle);
    ctx.closePath();
    ctx.fill();

    ctx.globalAlpha = 0.9;
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(cx, cy);
    ctx.lineTo(cx + Math.cos(angle) * radius, cy + Math.sin(angle) * radius);
    ctx.stroke();

    blips.forEach((b) => {
      const bx = cx + Math.cos(b.a) * (radius * b.r);
      const by = cy + Math.sin(b.a) * (radius * b.r);
      ctx.globalAlpha = 0.95;
      ctx.fillStyle = accent;
      ctx.beginPath();
      ctx.arc(bx, by, 3.5, 0, Math.PI * 2);
      ctx.fill();
    });

    angle = (angle + 0.025) % (Math.PI * 2);
    requestAnimationFrame(draw);
  }

  draw();
}
initRadar();

// ----------------------------------------------------------------------------
// 4. COMMS CONSOLE: WAVEFORM, CHANNEL SELECTOR & PHP TRANSMISSION
// ----------------------------------------------------------------------------
let waveEnergy = 0.25;

function initCommsWaveform() {
  const canvas = document.getElementById('commsWaveform');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let phase = 0;

  function renderWave() {
    const accent = getComputedStyle(document.body).getPropertyValue('--accent').trim() || '#00f0ff';
    const w = canvas.width;
    const h = canvas.height;
    ctx.clearRect(0, 0, w, h);

    ctx.strokeStyle = accent;
    ctx.lineWidth = 2;
    ctx.beginPath();

    for (let x = 0; x <= w; x += 4) {
      const amp = (h * 0.34) * waveEnergy;
      const y = h / 2
        + Math.sin(x * 0.035 + phase) * amp
        + Math.cos(x * 0.08 - phase * 1.6) * (amp * 0.4);
      if (x === 0) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    }
    ctx.stroke();

    waveEnergy += (0.22 - waveEnergy) * 0.05;
    phase += 0.09;
    requestAnimationFrame(renderWave);
  }

  renderWave();
}
initCommsWaveform();

// Channel selector pills
const missionInput = document.getElementById('missionType');
const freqBadge = document.getElementById('commsFreqBadge');
document.querySelectorAll('.channel-card').forEach((card) => {
  card.addEventListener('click', () => {
    document.querySelectorAll('.channel-card').forEach((c) => c.classList.remove('active'));
    card.classList.add('active');
    if (missionInput) missionInput.value = card.getAttribute('data-channel');
    if (freqBadge) freqBadge.textContent = `FREQ: ${card.getAttribute('data-freq')}`;
    waveEnergy = 0.85;
  });
});

// Live payload byte counter & waveform boost while typing
const msgField = document.getElementById('senderMsg');
const payloadCounter = document.getElementById('payloadCounter');
[document.getElementById('senderName'), document.getElementById('senderEmail'), msgField].forEach((el) => {
  el?.addEventListener('input', () => {
    waveEnergy = 0.95;
    if (payloadCounter && msgField) {
      const bytes = new TextEncoder().encode(msgField.value).length;
      payloadCounter.textContent = `PAYLOAD: ${String(bytes).padStart(3, '0')} BYTES`;
    }
  });
});

const commsForm = document.getElementById('commsForm');
const terminalLog = document.getElementById('terminalLog');
const transmitBar = document.querySelector('#transmitProgress span');

commsForm?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const payload = {
    senderName: document.getElementById('senderName').value.trim(),
    senderEmail: document.getElementById('senderEmail').value.trim(),
    missionType: missionInput ? missionInput.value : 'Freelance Quest',
    senderMsg: msgField ? msgField.value.trim() : ''
  };

  if (transmitBar) transmitBar.style.width = '55%';
  waveEnergy = 1.0;
  terminalLog.innerHTML = '<div>&gt; ENCRYPTING &amp; TRANSMITTING PACKET TO api/comms.php...</div>';

  try {
    const res = await fetch('api/comms.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (!res.ok || !data.ok) {
      if (transmitBar) transmitBar.style.width = '0%';
      terminalLog.innerHTML = `<div>&gt; ERROR: ${data.error || 'TRANSMISSION_FAILED'}</div>`;
      return;
    }

    if (transmitBar) transmitBar.style.width = '100%';
    terminalLog.innerHTML = `
      <div>&gt; PACKET_ID: [${data.packet_id}] ENCRYPTED &amp; SAVED BY PHP!</div>
      <div>&gt; CHANNEL: ${data.mission.toUpperCase()} // CALLSIGN: ${data.name.toUpperCase()}</div>
      <div>&gt; STATUS: 200 OK — LOGGED TO storage/comms_log.json</div>
    `;
    commsForm.reset();
    if (payloadCounter) payloadCounter.textContent = 'PAYLOAD: 000 BYTES';
    setTimeout(() => { if (transmitBar) transmitBar.style.width = '0%'; }, 1600);
  } catch {
    if (transmitBar) transmitBar.style.width = '0%';
    terminalLog.innerHTML = '<div>&gt; NETWORK_ERROR: Failed to reach api/comms.php.</div>';
  }
});

const copyBtn = document.getElementById('copyEmailBtn');
copyBtn?.addEventListener('click', async () => {
  const email = document.getElementById('emailText').textContent;
  const statusEl = document.getElementById('copyStatus');
  try {
    await navigator.clipboard.writeText(email);
    statusEl.textContent = 'COPIED!';
    setTimeout(() => { statusEl.textContent = 'COPY'; }, 1800);
  } catch {
    statusEl.textContent = 'READY';
  }
});

// ----------------------------------------------------------------------------
// 5. ACTIVE NAV LINK ON SCROLL
// ----------------------------------------------------------------------------
const navLinks = document.querySelectorAll('.nav-link');
const sections = document.querySelectorAll('.hud-section');

window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach((sec) => {
    if (window.scrollY >= sec.offsetTop - 160) {
      current = sec.getAttribute('id');
    }
  });
  navLinks.forEach((link) => {
    link.classList.toggle('active', link.getAttribute('href') === `#${current}`);
  });
});
