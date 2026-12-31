<?php
// ============================================================================
// EXPERIENCE PHOTO ARCHIVE - GROUPED TUCKED STACKS & SINGLE MOMENTS
// ============================================================================

$experienceGroups = [
    [
        'code' => 'EXP-01',
        'title' => 'Creative Studio Photography Session',
        'desc' => 'Behind-the-scenes studio production, lighting setup, framing tests, and final visual review.',
        'photos' => [
            ['file' => 'studio-shoot-monochrome-portrait.jpg', 'caption' => 'Behind-the-scenes monochrome portrait during the studio session.'],
            ['file' => 'studio-shoot-lighting-setup.jpg', 'caption' => 'Testing camera angles and studio backdrop lighting.'],
            ['file' => 'studio-shoot-take-01.jpg', 'caption' => 'Directing and capturing visual assets — Take 01.'],
            ['file' => 'studio-shoot-take-02.jpg', 'caption' => 'Refining composition and framing — Take 02.'],
            ['file' => 'studio-shoot-visual-check.jpg', 'caption' => 'Reviewing captured frames and lighting balance on set.'],
            ['file' => 'studio-shoot-final-frame.jpg', 'caption' => 'Wrapping up the studio shoot with final visual frames.'],
            ['file' => 'studio-shoot-post-review.jpg', 'caption' => 'Inspecting raw photo results and selecting deliverables.'],
        ],
    ],
    [
        'code' => 'EXP-02',
        'title' => 'Event Organizer',
        'desc' => 'Coordinating formal event operations, rundown execution, and on-site program management as an Event Organizer.',
        'photos' => [
            ['file' => 'formal-event-program-host.jpg', 'caption' => 'Event Organizer on duty — managing rundown and formal program flow.'],
            ['file' => 'formal-event-evening-session.jpg', 'caption' => 'Evening session coordination during the formal event program.'],
        ],
    ],
    [
        'code' => 'EXP-03',
        'title' => 'Informatics Campus Event Committee',
        'desc' => 'Serving as field coordinator and collaborating with the Informatics committee team.',
        'photos' => [
            ['file' => 'informatics-field-coordinator.jpg', 'caption' => 'Leading outdoor coordination on campus with a megaphone.'],
            ['file' => 'informatics-committee-team.jpg', 'caption' => 'Break and camaraderie with fellow Informatics committee members.'],
        ],
    ],
    [
        'code' => 'EXP-04',
        'title' => 'Event Props & Technical Execution',
        'desc' => 'Hands-on assembly of stage props, logistics setup, and on-site event execution.',
        'photos' => [
            ['file' => 'event-props-technical-prep.jpg', 'caption' => 'Hands-on assembly and preparation of stage props.'],
            ['file' => 'event-logistics-setup.jpg', 'caption' => 'Preparing materials and technical logistics ahead of the event.'],
            ['file' => 'event-onsite-execution.jpg', 'caption' => 'Coordinating equipment and crew readiness on site.'],
        ],
    ],
    [
        'code' => 'EXP-05',
        'title' => 'Short Film Screening & Review',
        'desc' => 'Attending the student short film screening and creative discussion session.',
        'photos' => [
            ['file' => 'short-film-screening-review.jpg', 'caption' => 'Student short film screening and creative review session.'],
        ],
    ],
    [
        'code' => 'EXP-06',
        'title' => 'IT & Networking Technician',
        'desc' => 'On-site IT support, network installation, cabling, and hardware maintenance wearing field safety gear.',
        'photos' => [
            ['file' => 'field-technical-operations.jpg', 'caption' => 'IT & Networking Technician on duty — on-site hardware, network installation, and field inspection.'],
        ],
    ],
    [
        'code' => 'EXP-07',
        'title' => 'High School Creative & OSIS Era',
        'desc' => 'Early leadership and creative media involvement at SMA St. Petra Surabaya.',
        'photos' => [
            ['file' => 'high-school-osis-creative-era.jpg', 'caption' => 'Creative media and OSIS involvement at SMA St. Petra Surabaya.'],
        ],
    ],
    [
        'code' => 'EXP-08',
        'title' => 'Team Coordination Snapshot',
        'desc' => 'Quick team briefing and project alignment moment.',
        'photos' => [
            ['file' => 'team-coordination-snapshot.jpg', 'caption' => 'Team briefing and project alignment moment.'],
        ],
    ],
];

$totalPhotos = array_sum(array_map(fn($g) => count($g['photos']), $experienceGroups));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EXPERIENCE_GALLERY // FERDINAND_W_HUD</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpolygon points='16,2 29,9 29,23 16,30 3,23 3,9' fill='%23050811' stroke='%2300f0ff' stroke-width='2.5'/%3E%3Ccircle cx='16' cy='16' r='5' fill='%2300f0ff'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="stylesheet" href="../assets/css/desktop-ui.css" />
  <link rel="stylesheet" href="../assets/css/mobile-ui.css" />
  <style>
    .exp-gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1.5rem;
    }
    .exp-gallery-card {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .exp-gallery-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 22px var(--accent-dim);
    }
    /* Tucked / Stacked Photo Deck */
    .photo-stack-wrap {
      position: relative;
      padding: 6px 6px 0 0;
    }
    .photo-stack-wrap.has-stack::before,
    .photo-stack-wrap.has-stack::after {
      content: '';
      position: absolute;
      inset: 0;
      border: 1px solid var(--border-color);
      background: rgba(10, 17, 34, 0.9);
      pointer-events: none;
    }
    .photo-stack-wrap.has-stack::before {
      transform: translate(6px, -6px);
      opacity: 0.55;
      z-index: 0;
    }
    .photo-stack-wrap.has-stack::after {
      transform: translate(3px, -3px);
      opacity: 0.8;
      z-index: 1;
    }
    .stack-main-frame {
      position: relative;
      z-index: 2;
      aspect-ratio: 16 / 10;
      cursor: pointer;
    }
    .stack-counter {
      position: absolute;
      top: 8px;
      right: 8px;
      z-index: 3;
      background: rgba(5, 8, 17, 0.86);
      border: 1px solid var(--accent);
      color: var(--accent);
      font-family: var(--font-mono);
      font-size: 0.72rem;
      padding: 0.12rem 0.45rem;
    }
    .stack-controls {
      position: absolute;
      bottom: 8px;
      right: 8px;
      z-index: 3;
      display: flex;
      gap: 0.35rem;
    }
    .stack-nav-btn {
      background: rgba(5, 8, 17, 0.88);
      border: 1px solid var(--border-color);
      color: #fff;
      font-family: var(--font-mono);
      font-size: 0.78rem;
      width: 28px;
      height: 26px;
      cursor: pointer;
      transition: 0.15s;
    }
    .stack-nav-btn:hover {
      background: var(--accent);
      color: #050811;
    }
    .exp-gallery-card h3 {
      font-family: var(--font-display);
      font-size: 0.98rem;
      margin-bottom: 0.2rem;
    }
    .exp-gallery-card p {
      color: var(--text-muted);
      font-size: 0.9rem;
    }
    .exp-file-tag {
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--accent);
      opacity: 0.85;
    }
    .lightbox-img {
      width: 100%;
      max-height: 58vh;
      object-fit: contain;
      border: 1px solid var(--border-color);
      background: #03060e;
      margin-bottom: 0.75rem;
    }
    .lb-thumbs {
      display: flex;
      gap: 0.5rem;
      overflow-x: auto;
      padding-bottom: 0.4rem;
      margin-top: 0.65rem;
    }
    .lb-thumb {
      width: 64px;
      height: 44px;
      object-fit: cover;
      border: 1px solid var(--border-color);
      opacity: 0.55;
      cursor: pointer;
      flex-shrink: 0;
    }
    .lb-thumb.active,
    .lb-thumb:hover {
      opacity: 1;
      border-color: var(--accent);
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
        <span class="player-tag">ARCHIVE // <strong>EXPERIENCE_LOG</strong></span>
        <span class="lvl-pill"><?= count($experienceGroups) ?> DECKS &bull; <?= $totalPhotos ?> PHOTOS</span>
      </div>
    </div>

    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-expanded="false" aria-label="Toggle Navigation Menu">[ &#9776; MENU ]</button>

    <nav class="hud-nav" aria-label="Experience Navigation">
      <a href="../index.php#experience" class="nav-link">[ &lt;- BACK_TO_PORTFOLIO ]</a>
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
          <span class="section-code">[ /experience ] // GROUPED_VISUAL_ARCHIVE</span>
          <h2>EXPERIENCE PHOTO DECKS</h2>
        </div>
        <span class="status-tag"><?= $totalPhotos ?> PHOTOS IN <?= count($experienceGroups) ?> CARDS</span>
      </div>

      <div class="exp-gallery-grid">
        <?php foreach ($experienceGroups as $idx => $group): ?>
          <?php
            $count = count($group['photos']);
            $first = $group['photos'][0];
            $photosJson = htmlspecialchars(json_encode($group['photos']), ENT_QUOTES, 'UTF-8');
          ?>
          <article class="hud-panel exp-gallery-card" data-group-idx="<?= $idx ?>" data-photos="<?= $photosJson ?>">
            <div class="panel-header">
              <span class="panel-id"><?= htmlspecialchars($group['code']) ?></span>
              <span class="status-tag"><?= $count > 1 ? "STACK: {$count} PHOTOS" : 'SINGLE' ?></span>
            </div>

            <div class="photo-stack-wrap <?= $count > 1 ? 'has-stack' : '' ?>">
              <div class="hud-photo-frame stack-main-frame">
                <img src="<?= htmlspecialchars($first['file']) ?>" alt="<?= htmlspecialchars($group['title']) ?>" loading="lazy" />
                <?php if ($count > 1): ?>
                  <span class="stack-counter">1 / <?= $count ?></span>
                  <div class="stack-controls">
                    <button type="button" class="stack-nav-btn stack-prev" aria-label="Previous photo">&lt;</button>
                    <button type="button" class="stack-nav-btn stack-next" aria-label="Next photo">&gt;</button>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div>
              <h3><?= htmlspecialchars($group['title']) ?></h3>
              <p class="card-caption"><?= htmlspecialchars($first['caption']) ?></p>
              <div class="exp-file-tag"><?= htmlspecialchars($first['file']) ?></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <!-- Lightbox Modal with Tucked Photo Strip -->
  <div class="hud-modal" id="photoModal" aria-hidden="true" role="dialog" aria-labelledby="lbTitle">
    <div class="hud-modal-backdrop" id="lbBackdrop"></div>
    <div class="hud-panel hud-modal-content" style="max-width: 780px;">
      <div class="panel-header">
        <span class="panel-id" id="lbCode">PHOTO_VIEWER</span>
        <button type="button" class="modal-close" id="lbClose">[ X ]</button>
      </div>
      <img id="lbImg" class="lightbox-img" src="" alt="" />
      <h3 id="lbTitle" style="font-family: var(--font-display); margin-bottom: 0.25rem;"></h3>
      <p id="lbDesc" style="color: var(--text-muted);"></p>
      <div class="exp-file-tag" id="lbFile" style="margin-top: 0.25rem;"></div>
      <div class="lb-thumbs" id="lbThumbs"></div>
    </div>
  </div>

  <footer class="hud-footer">
    <span>ARCHIVE // PHP <?= phpversion() ?> EXPERIENCE_MODULE</span>
    <span>© <?= date('Y') ?> FERDINAND_W // ALL_RIGHTS_RESERVED</span>
  </footer>

  <script src="../assets/js/viewport-sensor.js"></script>
  <script src="../assets/js/app.js"></script>
  <script>
    const photoModal = document.getElementById('photoModal');
    const lbImg = document.getElementById('lbImg');
    const lbTitle = document.getElementById('lbTitle');
    const lbDesc = document.getElementById('lbDesc');
    const lbFile = document.getElementById('lbFile');
    const lbCode = document.getElementById('lbCode');
    const lbThumbs = document.getElementById('lbThumbs');

    document.querySelectorAll('.exp-gallery-card').forEach((card) => {
      const photos = JSON.parse(card.dataset.photos || '[]');
      let curIdx = 0;

      const imgEl = card.querySelector('.stack-main-frame img');
      const counterEl = card.querySelector('.stack-counter');
      const captionEl = card.querySelector('.card-caption');
      const fileEl = card.querySelector('.exp-file-tag');

      function showCardPhoto(idx) {
        curIdx = (idx + photos.length) % photos.length;
        const item = photos[curIdx];
        imgEl.src = item.file;
        if (counterEl) counterEl.textContent = `${curIdx + 1} / ${photos.length}`;
        if (captionEl) captionEl.textContent = item.caption;
        if (fileEl) fileEl.textContent = item.file;
      }

      card.querySelector('.stack-prev')?.addEventListener('click', (e) => {
        e.stopPropagation();
        showCardPhoto(curIdx - 1);
      });
      card.querySelector('.stack-next')?.addEventListener('click', (e) => {
        e.stopPropagation();
        showCardPhoto(curIdx + 1);
      });

      card.querySelector('.stack-main-frame')?.addEventListener('click', () => {
        const title = card.querySelector('h3').textContent;
        const code = card.querySelector('.panel-id').textContent;
        openLightbox(code, title, photos, curIdx);
      });
    });

    function openLightbox(code, title, photos, startIdx) {
      lbCode.textContent = `${code} // ${photos.length} PHOTO(S)`;
      lbTitle.textContent = title;

      function setActive(i) {
        const item = photos[i];
        lbImg.src = item.file;
        lbImg.alt = title;
        lbDesc.textContent = item.caption;
        lbFile.textContent = item.file;
        lbThumbs.querySelectorAll('.lb-thumb').forEach((t, ti) => {
          t.classList.toggle('active', ti === i);
        });
      }

      lbThumbs.innerHTML = photos.length > 1
        ? photos.map((p, i) => `<img src="${p.file}" class="lb-thumb${i === startIdx ? ' active' : ''}" data-i="${i}" alt="" />`).join('')
        : '';

      lbThumbs.querySelectorAll('.lb-thumb').forEach((t) => {
        t.addEventListener('click', () => setActive(Number(t.dataset.i)));
      });

      setActive(startIdx);
      photoModal.classList.add('open');
      photoModal.setAttribute('aria-hidden', 'false');
    }

    function closeLb() {
      if (document.activeElement instanceof HTMLElement && photoModal.contains(document.activeElement)) {
        document.activeElement.blur();
      }
      photoModal.classList.remove('open');
      photoModal.setAttribute('aria-hidden', 'true');
    }
    document.getElementById('lbClose')?.addEventListener('click', closeLb);
    document.getElementById('lbBackdrop')?.addEventListener('click', closeLb);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLb(); });
  </script>
</body>
</html>
