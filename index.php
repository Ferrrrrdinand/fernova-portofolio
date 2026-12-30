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
                <a href="fernova/" class="cyber-btn secondary"><span>[ ENTER_FERNOVA -&gt; ]</span></a>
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
        <a href="fernova/" class="cyber-btn secondary"><span>[ PORTAL: FERNOVA -&gt; ]</span></a>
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
                  <a href="<?= htmlspecialchars($goal['link']) ?>" class="cyber-btn primary full-width">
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
                <img src="<?= htmlspecialchars($ach['photo']) ?>" alt="<?= htmlspecialchars($ach['title']) ?>" loading="lazy" />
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
          <div class="node-list">
            <a href="<?= htmlspecialchars($player['github']) ?>" target="_blank" rel="noopener noreferrer" class="node-item">
              <span class="node-code">[GH]</span>
              <div>
                <strong>GITHUB_ARCHIVE</strong>
                <span>github.com/ferdinand-widjaja</span>
              </div>
              <span class="node-ping">11ms ↗</span>
            </a>
            <a href="<?= htmlspecialchars($player['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="node-item">
              <span class="node-code">[IN]</span>
              <div>
                <strong>LINKEDIN_RELAY</strong>
                <span>linkedin.com/in/ferdinand-widjaja</span>
              </div>
              <span class="node-ping">16ms ↗</span>
            </a>
            <button type="button" class="node-item copy-email-btn" id="copyEmailBtn">
              <span class="node-code">[EM]</span>
              <div>
                <strong>DIRECT_FREQUENCY</strong>
                <span id="emailText"><?= htmlspecialchars($player['email']) ?></span>
              </div>
              <span class="node-ping" id="copyStatus">COPY</span>
            </button>
          </div>

          <div class="recent-packets">
            <div class="sub-heading">// RECENT_PACKETS (PHP_LOG)</div>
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
            <?php if (empty($recentPackets)): ?>
              <div class="packet-empty">&gt; No transmissions logged yet.</div>
            <?php else: ?>
              <?php foreach ($recentPackets as $pkt): ?>
                <div class="packet-item">
                  <span class="pkt-id">[<?= htmlspecialchars($pkt['packet_id'] ?? 'PKT') ?>]</span>
                  <span class="pkt-meta"><?= htmlspecialchars(strtoupper($pkt['name'] ?? 'ANON')) ?> // <?= htmlspecialchars($pkt['mission'] ?? 'QUEST') ?></span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
