<?php
require_once __DIR__ . '/data/portfolio.php';
require_once __DIR__ . '/includes/header.php';
?>

  <main class="hud-container">
    <!-- SECTION 1: HERO / CHARACTER BRIEFING -->
    <section id="hero" class="hud-section hero-section">
      <div class="hero-grid">
        <!-- Left: Character Card -->
        <div class="hud-panel character-panel">
          <div class="panel-header">
            <button type="button" class="panel-id unit-chip" id="unitIdBadge" title="Click to cycle unit diagnostics">
              <span class="unit-led" aria-hidden="true"></span>
              <span class="unit-label">UNIT_ID</span>
              <span class="unit-sep">//</span>
              <span class="unit-hex" id="unitHexText"><?= htmlspecialchars($player['unit_id']) ?></span>
              <span class="unit-diag" id="unitDiagText">SYNC 99.8%</span>
            </button>
            <span class="status-tag">STATUS: <?= htmlspecialchars($player['status']) ?></span>
          </div>

          <div class="character-body">
            <div class="avatar-frame">
              <div class="avatar-ring"></div>
              <svg class="cyber-avatar" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Cyberpunk Avatar">
                <polygon points="90,12 158,50 158,130 90,168 22,130 22,50" stroke="currentColor" stroke-width="2" fill="rgba(0, 240, 255, 0.06)" />
                <polygon points="90,26 144,57 144,123 90,154 36,123 36,57" stroke="currentColor" stroke-width="1" stroke-dasharray="4 4" opacity="0.6" />
                <path d="M58 84 L74 62 L106 62 L122 84 L114 118 L90 130 L66 118 Z" fill="rgba(10, 18, 32, 0.9)" stroke="currentColor" stroke-width="2.2" />
                <path d="M64 84 L116 84 L108 98 L72 98 Z" fill="currentColor" opacity="0.85" />
                <line x1="90" y1="62" x2="90" y2="84" stroke="currentColor" stroke-width="1.5" opacity="0.7" />
                <path d="M50 144 C56 128, 72 124, 90 124 C108 124, 124 128, 130 144" stroke="currentColor" stroke-width="2" />
              </svg>
              <span class="avatar-rank">RANK: <?= htmlspecialchars($player['rank']) ?></span>
            </div>

            <div class="character-info">
              <h1 class="glitch-title" data-text="<?= htmlspecialchars($player['title']) ?>"><?= htmlspecialchars($player['title']) ?></h1>
              <p class="hero-role"><?= htmlspecialchars($player['role']) ?></p>
              <p class="hero-desc"><?= htmlspecialchars($player['bio']) ?></p>

              <div class="hero-actions">
                <a href="#goals" class="cyber-btn primary"><span>[ VIEW_GOALS ]</span></a>
                <a href="https://www.fernova.my.id/" target="_blank" rel="noopener noreferrer" class="cyber-btn secondary"><span>[ ENTER_FERNOVA -&gt; ]</span></a>
                <a href="#comms" class="cyber-btn ghost"><span>[ SEND_COMMS ]</span></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Tactical Radar & Core Attributes -->
        <div class="hud-panel radar-panel">
          <div class="panel-header">
            <span class="panel-id">TACTICAL_RADAR // v2.6</span>
            <span class="status-tag">SCANNING...</span>
          </div>

          <div class="radar-wrap">
            <canvas id="radarCanvas" width="230" height="230" aria-label="Tactical Radar"></canvas>
            <div class="radar-coords">
              <span>LAT: <?= htmlspecialchars($player['lat']) ?></span>
              <span>LON: <?= htmlspecialchars($player['lon']) ?></span>
              <span>PING: <?= htmlspecialchars($player['ping']) ?></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: GOALS & FERNOVA DIRECTION -->
    <section id="goals" class="hud-section">
      <div class="section-header">
        <div>
          <span class="section-code">[02] // MISSION_GOALS</span>
          <h2>GOALS &amp; FERNOVA ROADMAP</h2>
        </div>
        <a href="https://www.fernova.my.id/" target="_blank" rel="noopener noreferrer" class="cyber-btn secondary"><span>[ PORTAL: FERNOVA -&gt; ]</span></a>
      </div>

      <div class="goals-grid">
        <?php foreach ($goals as $goal): ?>
          <article class="hud-panel goal-card">
            <div>
              <div class="panel-header">
                <span class="panel-id"><?= htmlspecialchars($goal['code']) ?></span>
                <span class="status-tag"><?= htmlspecialchars($goal['status']) ?></span>
              </div>
              <h3><?= htmlspecialchars($goal['title']) ?></h3>
              <p class="goal-desc"><?= htmlspecialchars($goal['desc']) ?></p>
            </div>
            <div>
              <div class="goal-progress-row">
                <span>PROGRESS</span>
                <span><?= (int)$goal['progress'] ?>%</span>
              </div>
              <div class="stat-track">
                <div class="stat-fill" style="--val: <?= (int)$goal['progress'] ?>%"></div>
              </div>
              <?php if (!empty($goal['link'])): ?>
                <div class="goal-action">
                  <a href="<?= htmlspecialchars($goal['link']) ?>" target="_blank" rel="noopener noreferrer" class="cyber-btn primary full-width">
                    <span><?= htmlspecialchars($goal['link_label'] ?? '[ OPEN_FERNOVA -> ]') ?></span>
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- SECTION 3: EXPERIENCE -->
    <section id="experience" class="hud-section">
      <div class="section-header">
        <div>
          <span class="section-code">[03] // CAREER_LOG</span>
          <h2>EXPERIENCE</h2>
        </div>
        <a href="experience/" class="cyber-btn secondary"><span>[ VIEW_ALL_PHOTOS -&gt; ]</span></a>
      </div>

      <div class="hud-panel">
        <div class="panel-header">
          <span class="panel-id">SERVICE_TIMELINE // VERIFIED</span>
          <span class="status-tag"><?= count($experiences) ?> RECORDS</span>
        </div>
        <div class="experience-timeline">
          <?php foreach ($experiences as $exp): ?>
            <?php $hasExpPhoto = !empty($exp['photo']) && file_exists(__DIR__ . '/' . $exp['photo']); ?>
            <article class="exp-item">
              <div class="exp-marker" aria-hidden="true"></div>
              <div class="exp-card-row">
                <div class="exp-content">
                  <div class="exp-top">
                    <span class="exp-period"><?= htmlspecialchars($exp['period']) ?></span>
                    <span class="exp-status"><?= htmlspecialchars($exp['status']) ?></span>
                  </div>
                  <h3><?= htmlspecialchars($exp['role']) ?></h3>
                  <div class="exp-org">// <?= htmlspecialchars($exp['org']) ?></div>
                  <p><?= htmlspecialchars($exp['summary']) ?></p>
                </div>
                <div class="hud-photo-frame exp-photo">
                  <?php if ($hasExpPhoto): ?>
                    <img src="<?= htmlspecialchars($exp['photo']) ?>" alt="<?= htmlspecialchars($exp['role']) ?>" loading="lazy" />
                  <?php else: ?>
                    <div class="photo-placeholder">
                      <span>[ PHOTO_SLOT ]</span>
                      <code><?= htmlspecialchars($exp['photo']) ?></code>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- SECTION 4: ACHIEVEMENTS -->
    <section id="achievements" class="hud-section">
      <div class="section-header">
        <div>
          <span class="section-code">[04] // UNLOCKED_RECORDS</span>
          <h2>ACHIEVEMENTS</h2>
        </div>
        <a href="achievements/" class="cyber-btn secondary"><span>[ VIEW_AWARD_PHOTOS -&gt; ]</span></a>
      </div>

      <div class="achievements-grid">
        <?php foreach ($achievements as $ach): ?>
          <?php $hasAchPhoto = !empty($ach['photo']) && file_exists(__DIR__ . '/' . $ach['photo']); ?>
          <article class="hud-panel achievement-card ach-with-photo">
            <div class="panel-header">
              <span class="panel-id"><?= htmlspecialchars($ach['code']) ?></span>
              <span class="status-tag"><?= htmlspecialchars($ach['xp']) ?></span>
            </div>
            <div class="hud-photo-frame ach-photo">
              <?php if ($hasAchPhoto): ?>
                <img src="<?= htmlspecialchars($ach['photo']) ?>" alt="<?= htmlspecialchars($ach['title']) ?>" />
              <?php else: ?>
                <div class="photo-placeholder">
                  <svg class="hud-vector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <?php if ($ach['icon'] === 'hud'): ?>
                      <polygon points="12,2 21,7 21,17 12,22 3,17 3,7" />
                      <circle cx="12" cy="12" r="3.5" />
                    <?php elseif ($ach['icon'] === 'game'): ?>
                      <rect x="2" y="7" width="20" height="10" rx="3" />
                      <line x1="7" y1="10" x2="7" y2="14" />
                      <line x1="5" y1="12" x2="9" y2="12" />
                      <circle cx="16.5" cy="11" r="1" fill="currentColor" />
                      <circle cx="18.5" cy="13" r="1" fill="currentColor" />
                    <?php else: ?>
                      <path d="M12 2L4 5.5V11.5C4 16.5 7.4 20.8 12 22C16.6 20.8 20 16.5 20 11.5V5.5L12 2Z" />
                      <polyline points="9,12 11,14 15,10" />
                    <?php endif; ?>
                  </svg>
                  <code><?= htmlspecialchars($ach['photo']) ?></code>
                </div>
              <?php endif; ?>
            </div>
            <div class="ach-info">
              <h3><?= htmlspecialchars($ach['title']) ?></h3>
              <p><?= htmlspecialchars($ach['desc']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- SECTION 4: COMMS TERMINAL / CONTACT -->
    <section id="comms" class="hud-section">
      <div class="section-header">
        <div>
          <span class="section-code">[05] // PHP_ENCRYPTED_CHANNEL</span>
          <h2>TACTICAL COMMS CONSOLE</h2>
        </div>
        <div class="comms-badges">
          <span class="status-tag">ENC: AES-256-CYBER</span>
          <span class="lvl-pill" id="commsFreqBadge">FREQ: 144.80 MHz</span>
        </div>
      </div>

      <div class="comms-grid">
        <div class="hud-panel terminal-panel">
          <div class="panel-header">
            <span class="panel-id">UPLINK // SECURE_RELAY_v2</span>
            <span class="status-tag" id="commsSignalTag">CARRIER: LOCKED</span>
          </div>

          <!-- Live Frequency Waveform -->
          <div class="waveform-box">
            <canvas id="commsWaveform" width="600" height="64" aria-label="Signal Waveform"></canvas>
            <div class="waveform-meta">
              <span>MODULATION: QAM-64</span>
              <span id="payloadCounter">PAYLOAD: 000 BYTES</span>
            </div>
          </div>

          <form id="commsForm" class="comms-form" action="api/comms.php" method="POST">
            <input type="hidden" id="missionType" name="missionType" value="Freelance Quest" />

            <!-- Interactive Radio Channel Selector -->
            <div class="form-row">
              <span class="hud-field-label">// SELECT_TRANSMISSION_CHANNEL</span>
              <div class="channel-grid" role="radiogroup" aria-label="Mission Channel">
                <button type="button" class="channel-card active" data-channel="Freelance Quest" data-freq="144.80 MHz">
                  <span class="ch-code">[CH-01]</span>
                  <strong>FREELANCE QUEST</strong>
                  <span class="ch-sub">Project / Build</span>
                </button>
                <button type="button" class="channel-card" data-channel="Full-Time Party" data-freq="228.40 MHz">
                  <span class="ch-code">[CH-02]</span>
                  <strong>FULL-TIME PARTY</strong>
                  <span class="ch-sub">Squad / Role</span>
                </button>
                <button type="button" class="channel-card" data-channel="Fernova Collab" data-freq="432.10 MHz">
                  <span class="ch-code">[CH-03]</span>
                  <strong>FERNOVA COLLAB</strong>
                  <span class="ch-sub">Co-Op / Lab</span>
                </button>
              </div>
            </div>

            <!-- 2-Column Tactical Inputs -->
            <div class="comms-input-row">
              <div class="form-row">
                <label for="senderName">CALLSIGN // NAME</label>
                <div class="hud-input-wrap">
                  <span class="input-prefix">&gt;_</span>
                  <input type="text" id="senderName" name="senderName" placeholder="Commander Alex" required />
                </div>
              </div>
              <div class="form-row">
                <label for="senderEmail">FREQUENCY // EMAIL</label>
                <div class="hud-input-wrap">
                  <span class="input-prefix">@</span>
                  <input type="email" id="senderEmail" name="senderEmail" placeholder="alex@cybercorp.io" required />
                </div>
              </div>
            </div>

            <div class="form-row">
              <label for="senderMsg">ENCRYPTED_BRIEFING // PAYLOAD</label>
              <div class="hud-input-wrap textarea-wrap">
                <textarea id="senderMsg" name="senderMsg" rows="4" placeholder="Type your mission briefing or collaboration details..." required></textarea>
              </div>
            </div>

            <div class="transmit-bar">
              <div class="transmit-progress" id="transmitProgress"><span></span></div>
              <button type="submit" class="cyber-btn primary full-width transmit-btn">
                <span>[ INITIATE_UPLINK_TRANSMISSION ]</span>
              </button>
            </div>
          </form>

          <div class="terminal-log" id="terminalLog" aria-live="polite">
            <div>&gt; RELAY STANDBY. READY FOR ENCRYPTED PACKET...</div>
          </div>
        </div>

        <div class="hud-panel direct-links-panel">
          <div class="panel-header">
            <span class="panel-id">SQUAD_UPLINK_NODES</span>
            <span class="status-tag">ONLINE</span>
          </div>
          <div class="node-icon-grid">
            <?php foreach ($socials as $soc): ?>
              <a
                href="<?= htmlspecialchars($soc['url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="node-icon-tile"
                title="<?= htmlspecialchars($soc['name'] . ' — ' . $soc['handle']) ?>"
                aria-label="<?= htmlspecialchars($soc['name']) ?>"
              >
                <?php switch ($soc['code']):
                  case 'WA': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5z"/><path d="M9.5 8.8c.3-.6.7-.6 1-.6h.5c.2 0 .4.1.5.4l.7 1.7c.1.2 0 .5-.1.6l-.5.6c.4.8 1.1 1.5 1.9 1.9l.6-.5c.2-.2.4-.2.6-.1l1.7.7c.3.1.4.3.4.5v.5c0 .3 0 .7-.6 1-.6.3-1.9.4-3.6-.4-1.8-.8-3.3-2.3-4.1-4.1-.8-1.7-.7-3-.4-3.6z"/></svg>
                  <?php break; case 'LN': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3C6.5 3 2 6.6 2 11c0 3.9 3.5 7.2 8.2 7.9.3.1.8.2.9.5.1.3.1.7 0 1l-.2.9c-.1.3-.3 1.1 1 .6 1.3-.5 6.9-4.1 9.4-7 1.8-2 2.7-3.9 2.7-3.9C22 6.6 17.5 3 12 3z"/><path d="M7.5 9.5v3h1.8M11 9.5v3M13.2 12.5v-3l2.2 3v-3M17.8 9.5H16.5v3h1.3"/></svg>
                  <?php break; case 'IN': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="8" y1="11" x2="8" y2="16"/><line x1="8" y1="8" x2="8" y2="8.01"/><path d="M12 16v-5m0 2.5a2.5 2.5 0 0 1 5 0V16"/></svg>
                  <?php break; case 'IG': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                  <?php break; case 'TT': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                  <?php break; case 'FB': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                  <?php break; case 'GH': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 19c-4.5 1.5-4.5-2.5-6-3m12 6v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/></svg>
                  <?php break; case 'YT': ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="4"/><polygon points="10,9 16,12 10,15" fill="currentColor" stroke="none"/></svg>
                  <?php break; default: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7.5A12 12 0 0 1 15 7.5l1-1.5a15 15 0 0 1 4.5 2.5C21.5 12 21.5 16 20 18.5a14 14 0 0 1-4.5 1.5l-1-1.5a11 11 0 0 1-5 0l-1 1.5A14 14 0 0 1 4 18.5C2.5 16 2.5 12 3.5 8.5A15 15 0 0 1 8 6l1 1.5z"/><circle cx="9.5" cy="13" r="1.2" fill="currentColor" stroke="none"/><circle cx="14.5" cy="13" r="1.2" fill="currentColor" stroke="none"/></svg>
                <?php endswitch; ?>
              </a>
            <?php endforeach; ?>

            <button
              type="button"
              class="node-icon-tile copy-email-btn"
              id="copyEmailBtn"
              title="Copy Email: <?= htmlspecialchars($player['email']) ?>"
              aria-label="Copy Email"
            >
              <span id="emailText" class="sr-only"><?= htmlspecialchars($player['email']) ?></span>
              <span id="copyStatus" class="sr-only">COPY</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3,7 12,13 21,7"/></svg>
            </button>
          </div>

          <?php
            $logPath = __DIR__ . '/storage/comms_log.json';
            $recentPackets = [];
            if (file_exists($logPath)) {
                $decodedLog = json_decode((string)file_get_contents($logPath), true);
                if (is_array($decodedLog)) {
                    $recentPackets = array_slice(array_reverse($decodedLog), 0, 3);
                }
            }
          ?>
          <?php if (!empty($recentPackets)): ?>
            <div class="recent-packets">
              <div class="sub-heading">// RECENT_PACKETS (PHP_LOG)</div>
              <?php foreach ($recentPackets as $pkt): ?>
                <div class="packet-item">
                  <span class="pkt-id">[<?= htmlspecialchars($pkt['packet_id'] ?? 'PKT') ?>]</span>
                  <span class="pkt-meta"><?= htmlspecialchars(strtoupper($pkt['name'] ?? 'ANON')) ?> // <?= htmlspecialchars($pkt['mission'] ?? 'QUEST') ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
