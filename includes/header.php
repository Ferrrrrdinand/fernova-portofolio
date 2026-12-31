<?php
$allowedThemes = ['cyan', 'magenta', 'matrix'];
$activeTheme = isset($_GET['theme']) && in_array($_GET['theme'], $allowedThemes, true)
    ? $_GET['theme']
    : 'cyan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CYBER_PORTFOLIO // <?= htmlspecialchars($player['tag']) ?>_HUD</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpolygon points='16,2 29,9 29,23 16,30 3,23 3,9' fill='%23050811' stroke='%2300f0ff' stroke-width='2.5'/%3E%3Ccircle cx='16' cy='16' r='5' fill='%2300f0ff'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="assets/css/desktop-ui.css" />
  <link rel="stylesheet" href="assets/css/mobile-ui.css" />
</head>
<body data-theme="<?= htmlspecialchars($activeTheme) ?>" data-ui-mode="desktop">
  <!-- Cyber Web Neural Canvas, Grid & Scanlines -->
  <canvas id="cyberBgCanvas" class="cyber-bg-canvas" aria-hidden="true"></canvas>
  <div class="hud-cyber-aura" aria-hidden="true"></div>
  <div class="hud-scanlines" aria-hidden="true"></div>
  <div class="hud-grid-bg" aria-hidden="true"></div>

  <!-- Top Fixed Game HUD Bar -->
  <header class="hud-topbar">
    <div class="hud-topbar-left">
      <div class="player-badge">
        <span class="pulse-dot"></span>
        <span class="player-tag">PLAYER // <strong><?= htmlspecialchars($player['tag']) ?></strong></span>
        <span class="lvl-pill">LVL <?= (int)$player['level'] ?></span>
      </div>
      <div class="vital-bars">
        <div class="vital-item" title="Health / Availability">
          <span class="vital-label">HP</span>
          <div class="segmented-bar hp-bar">
            <span style="width: <?= (int)$player['hp'] ?>%"></span>
          </div>
          <span class="vital-val"><?= (int)$player['hp'] ?>/<?= (int)$player['hp_max'] ?></span>
        </div>
        <div class="vital-item" title="Energy / Focus">
          <span class="vital-label">EN</span>
          <div class="segmented-bar en-bar">
            <span style="width: <?= (int)$player['energy'] ?>%"></span>
          </div>
          <span class="vital-val"><?= (int)$player['energy'] ?>%</span>
        </div>
        <div class="vital-item" title="Experience Points">
          <span class="vital-label">XP</span>
          <div class="segmented-bar xp-bar">
            <span style="width: <?= (int)$player['xp_pct'] ?>%"></span>
          </div>
          <span class="vital-val"><?= htmlspecialchars($player['xp']) ?></span>
        </div>
      </div>
    </div>

    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-expanded="false" aria-label="Toggle Navigation Menu">[ &#9776; MENU ]</button>

    <nav class="hud-nav" aria-label="HUD Navigation">
      <a href="#hero" class="nav-link active">[01] BRIEFING</a>
      <a href="#goals" class="nav-link">[02] GOALS</a>
      <a href="#experience" class="nav-link">[03] EXPERIENCE</a>
      <a href="#achievements" class="nav-link">[04] ACHIEVEMENTS</a>
      <a href="#comms" class="nav-link">[05] COMMS</a>
      <a href="fernova/" class="nav-link nav-fernova">[ FERNOVA ↗ ]</a>
    </nav>

    <div class="hud-topbar-right">
      <span class="ui-sensor-badge" id="uiSensorBadge" title="Automatic Screen Sensor">UI: COMPUTER</span>
      <div class="theme-switcher" role="group" aria-label="HUD Color Mode">
        <button class="theme-btn <?= $activeTheme === 'cyan' ? 'active' : '' ?>" data-set-theme="cyan" title="Cyber Cyan">CYBER</button>
        <button class="theme-btn <?= $activeTheme === 'magenta' ? 'active' : '' ?>" data-set-theme="magenta" title="Neon Overdrive">NEON</button>
        <button class="theme-btn <?= $activeTheme === 'matrix' ? 'active' : '' ?>" data-set-theme="matrix" title="Hacker Green">MATRIX</button>
      </div>
      <div class="hud-clock" id="hudClock"><?= date('H:i:s') ?></div>
    </div>
  </header>
