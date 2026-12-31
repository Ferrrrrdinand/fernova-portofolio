<?php
// ============================================================================
// ACHIEVEMENTS & AWARDING PHOTO GALLERY (DEDICATED /achievements SOURCE CODE)
// ============================================================================

$awardPhotos = [
    ['file' => 'komunikasi-fiesta-1st-winner.jpg', 'title' => '1st Winner Trophy & Plaque', 'desc' => 'Receiving the 1st Winner trophy and award plaque on stage at Komunikasi Fiesta 2023.'],
    ['file' => 'komunikasi-fiesta-awarding-group.jpg', 'title' => 'Awarding Group Celebration', 'desc' => 'Group celebration and documentation right after winning 1st place.'],
    ['file' => 'komunikasi-fiesta-team-portrait.jpg', 'title' => 'Backstage Team Portrait', 'desc' => 'Team portrait backstage following the awarding session.'],
    ['file' => 'komunikasi-fiesta-closing-night.jpg', 'title' => 'Closing Night Highlights', 'desc' => 'Memorable closing night highlights with the competition team.'],
    ['file' => 'komunikasi-fiesta-prep-evening.jpg', 'title' => 'Pre-Show Venue Check', 'desc' => 'Pre-show coordination and venue readiness check before awarding.'],
    ['file' => 'komunikasi-fiesta-stage-night.jpg', 'title' => 'Main Stage Atmosphere', 'desc' => 'Capturing the live atmosphere during the awarding stage event.'],
    ['file' => 'oisema-2023-2nd-place-short-movie.jpg', 'title' => '2nd Place Short Movie — OISEMA 2023', 'desc' => 'Awarding 2nd Place in Short Movie at OISEMA 2023 (Olympiad of Islamic Educational Management, UIN Sunan Ampel Surabaya).'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ACHIEVEMENTS_ARCHIVE // FERDINAND_W_HUD</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpolygon points='16,2 29,9 29,23 16,30 3,23 3,9' fill='%23050811' stroke='%2300f0ff' stroke-width='2.5'/%3E%3Ccircle cx='16' cy='16' r='5' fill='%2300f0ff'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="stylesheet" href="../assets/css/desktop-ui.css" />
  <link rel="stylesheet" href="../assets/css/mobile-ui.css" />
  <style>
    .ach-gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
      gap: 1.35rem;
    }
    .ach-gallery-card {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .ach-gallery-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 22px var(--accent-dim);
    }
    .ach-gallery-card .hud-photo-frame {
      aspect-ratio: 16 / 10;
    }
    .ach-gallery-card h3 {
      font-family: var(--font-display);
      font-size: 0.98rem;
      margin-bottom: 0.2rem;
    }
    .ach-gallery-card p {
      color: var(--text-muted);
      font-size: 0.9rem;
    }
    .lightbox-img {
      width: 100%;
      max-height: 64vh;
      object-fit: contain;
      border: 1px solid var(--border-color);
      background: #03060e;
      margin-bottom: 0.85rem;
    }
  </style>
</head>
<body data-theme="cyan" data-ui-mode="desktop">
  <canvas id="cyberBgCanvas" class="cyber-bg-canvas" aria-hidden="true"></canvas>
  <div class="hud-cyber-aura" aria-hidden="true"></div>
  <div class="hud-scanlines" aria-hidden="true"></div>
  <div class="hud-grid-bg" aria-hidden="true"></div>

  <header class="hud-topbar">
    <div class="hud-topbar-left">
      <div class="player-badge">
        <span class="pulse-dot"></span>
        <span class="player-tag">ARCHIVE // <strong>ACHIEVEMENTS</strong></span>
        <span class="lvl-pill"><?= count($awardPhotos) ?> AWARD PHOTOS</span>
      </div>
    </div>

    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-expanded="false" aria-label="Toggle Navigation Menu">[ &#9776; MENU ]</button>

    <nav class="hud-nav" aria-label="Achievements Navigation">
      <a href="../index.php#achievements" class="nav-link">[ &lt;- BACK_TO_PORTFOLIO ]</a>
      <a href="../experience/" class="nav-link">[ EXPERIENCE_DECKS ]</a>
      <a href="../fernova/" class="nav-link nav-fernova">[ FERNOVA ↗ ]</a>
    </nav>

    <div class="hud-topbar-right">
      <span class="ui-sensor-badge" id="uiSensorBadge" title="Automatic Screen Sensor">UI: COMPUTER</span>
      <div class="theme-switcher" role="group" aria-label="HUD Color Mode">
        <button class="theme-btn active" data-set-theme="cyan">CYBER</button>
        <button class="theme-btn" data-set-theme="magenta">NEON</button>
        <button class="theme-btn" data-set-theme="matrix">MATRIX</button>
      </div>
      <div class="hud-clock" id="hudClock"><?= date('H:i:s') ?></div>
    </div>
  </header>

  <main class="hud-container">
    <section class="hud-section">
      <div class="section-header">
        <div>
          <span class="section-code">[ /achievements ] // KOMUNIKASI_FIESTA_2023</span>
          <h2>AWARDING &amp; ACHIEVEMENT PHOTOS</h2>
        </div>
        <span class="status-tag">1ST WINNER &bull; <?= count($awardPhotos) ?> PHOTOS</span>
      </div>

      <div class="ach-gallery-grid">
        <?php foreach ($awardPhotos as $idx => $p): ?>
          <article
            class="hud-panel ach-gallery-card"
            data-src="<?= htmlspecialchars($p['file']) ?>"
            data-title="<?= htmlspecialchars($p['title']) ?>"
            data-desc="<?= htmlspecialchars($p['desc']) ?>"
            data-code="ACH-0<?= $idx + 1 ?>"
          >
            <div class="panel-header">
              <span class="panel-id">ACH-0<?= $idx + 1 ?></span>
              <span class="status-tag"><?= $p['file'] === 'oisema-2023-2nd-place-short-movie.jpg' ? '2ND_PLACE' : '1ST_WINNER' ?></span>
            </div>
            <div class="hud-photo-frame">
              <img src="<?= htmlspecialchars($p['file']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy" />
            </div>
            <div>
              <h3><?= htmlspecialchars($p['title']) ?></h3>
              <p><?= htmlspecialchars($p['desc']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <div class="hud-modal" id="achModal" aria-hidden="true" role="dialog" aria-labelledby="achLbTitle">
    <div class="hud-modal-backdrop" id="achLbBackdrop"></div>
    <div class="hud-panel hud-modal-content" style="max-width: 760px;">
      <div class="panel-header">
        <span class="panel-id" id="achLbCode">AWARD_VIEWER</span>
        <button type="button" class="modal-close" id="achLbClose">[ X ]</button>
      </div>
      <img id="achLbImg" class="lightbox-img" src="" alt="" />
      <h3 id="achLbTitle" style="font-family: var(--font-display); margin-bottom: 0.25rem;"></h3>
      <p id="achLbDesc" style="color: var(--text-muted);"></p>
    </div>
  </div>

  <footer class="hud-footer">
    <span>ARCHIVE // PHP <?= phpversion() ?> ACHIEVEMENTS_MODULE</span>
    <span>© <?= date('Y') ?> FERDINAND_W // ALL_RIGHTS_RESERVED</span>
  </footer>

  <script src="../assets/js/viewport-sensor.js"></script>
  <script src="../assets/js/app.js"></script>
  <script>
    const achModal = document.getElementById('achModal');
    const achLbImg = document.getElementById('achLbImg');
    const achLbTitle = document.getElementById('achLbTitle');
    const achLbDesc = document.getElementById('achLbDesc');
    const achLbCode = document.getElementById('achLbCode');

    document.querySelectorAll('.ach-gallery-card').forEach((card) => {
      card.addEventListener('click', () => {
        achLbCode.textContent = card.dataset.code;
        achLbImg.src = card.dataset.src;
        achLbImg.alt = card.dataset.title;
        achLbTitle.textContent = card.dataset.title;
        achLbDesc.textContent = card.dataset.desc;
        achModal.classList.add('open');
        achModal.setAttribute('aria-hidden', 'false');
      });
    });

    function closeAchLb() {
      if (document.activeElement instanceof HTMLElement && achModal.contains(document.activeElement)) {
        document.activeElement.blur();
      }
      achModal.classList.remove('open');
      achModal.setAttribute('aria-hidden', 'true');
    }
    document.getElementById('achLbClose')?.addEventListener('click', closeAchLb);
    document.getElementById('achLbBackdrop')?.addEventListener('click', closeAchLb);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAchLb(); });
  </script>
</body>
</html>
