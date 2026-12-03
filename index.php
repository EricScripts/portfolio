<?php
require __DIR__ . '/includes/functions.php';
$cfg      = require __DIR__ . '/data/config.php';
$projects = require __DIR__ . '/data/projects.php';
$skills   = require __DIR__ . '/data/skills.php';
$creativeItems = require __DIR__ . '/data/creative.php';
$cfg = is_array($cfg) ? $cfg : [];
$projects = is_array($projects) ? $projects : [];
$skills = is_array($skills) ? $skills : [];
$creativeItems = is_array($creativeItems) ? $creativeItems : [];
$heroRoles = ['Web Developer', 'Photographer', 'Video Editor'];
$rolesJson = json_encode($heroRoles, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$email = $cfg['email'] ?? '[Your email address]';
$github = $cfg['github'] ?? '[Your GitHub URL]';
$hasEmail = is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
$hasGithub = is_http_url($github);
include __DIR__ . '/includes/header.php';
?>

<main id="main">
<header class="hero" id="top">
  <canvas id="net" aria-hidden="true"></canvas>
  <div class="photo-glow" id="photo-glow" aria-hidden="true"></div>
  <h1 class="hero-name" id="hero-name">
    <span><?= e($cfg['name_first'] ?? '') ?></span><span><?= e($cfg['name_last'] ?? '') ?><em>.</em></span>
  </h1>
  <div class="photo-parallax" id="photo-parallax" aria-hidden="true">
    <div class="photo-float">
      <img class="photo" id="photo" src="assets/img/photo.png" alt="" width="768" height="782" decoding="async" fetchpriority="high">
    </div>
  </div>
  <div class="hero-vignette" aria-hidden="true"></div>
  <div class="hero-foreground">
    <span class="mono corner l hero-enter">Building in the open</span>
    <a class="mono corner resume-link hero-enter" href="assets/cv.pdf" target="_blank" rel="noopener noreferrer">My CV / Resume ↗</a>
    <span class="mono corner r hero-enter">Web / Systems / Community</span>
    <p class="mono hero-role"><span>IT STUDENT ·</span><span class="role-rotator" id="role-rotator" data-roles="<?= e($rolesJson) ?>" aria-live="off"><?= e($heroRoles[0]) ?></span><span class="typing-caret" aria-hidden="true"></span></p>
    <div class="tech-chips" aria-hidden="true">
      <span class="tech-chip" data-depth="0.55">PHP</span>
      <span class="tech-chip" data-depth="0.8">MySQL</span>
      <span class="tech-chip" data-depth="1.1">PostgreSQL</span>
      <span class="tech-chip" data-depth="0.7">Prisma</span>
      <span class="tech-chip" data-depth="1.05">Camera</span>
      <span class="tech-chip" data-depth="0.9">Premiere Pro</span>
    </div>
    <div class="hero-cta">
      <p class="lead"><?= e($cfg['tagline'] ?? '') ?></p>
      <div class="btns">
        <a class="btn p" href="#projects">Explore my work <span class="btn-arrow" aria-hidden="true">↗</span></a>
        <a class="btn" href="#contact">Let’s talk <span class="btn-arrow" aria-hidden="true">↗</span></a>
      </div>
    </div>
    <div class="side l hero-enter"><b>Connect</b><?php if ($hasGithub): ?><a href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php else: ?>GitHub: <?= e($github) ?><?php endif; ?><br><a href="#contact">Email ↗</a></div>
    <div class="side r hero-enter"><b>Currently into</b>PHP &amp; MySQL<br>PostgreSQL &amp; Prisma<br>Clean UI design</div>
  </div>
</header>

<section id="projects"><div class="wrap">
  <div class="mono label" data-reveal>01 / Projects</div>
  <h2 data-reveal>Things I’ve built</h2>
  <div class="grid">
    <?php foreach ($projects as $i => $p): if (!is_array($p)) continue;
      $points = isset($p['points']) && is_array($p['points']) ? $p['points'] : [];
      $stack = isset($p['stack']) && is_array($p['stack']) ? $p['stack'] : [];
      $projectImage = $p['image'] ?? '';
      $hasProjectImage = is_project_image_path($projectImage);
      $projectAlt = isset($p['image_alt']) && is_string($p['image_alt']) && trim($p['image_alt']) !== ''
          ? trim($p['image_alt'])
          : (($p['title'] ?? 'Project') . ' live preview');
      $projectLink = $p['link'] ?? '';
      $hasProjectLink = is_http_url($projectLink);
      $githubLink = $p['github'] ?? '';
      $hasGithubLink = is_http_url($githubLink);
      $projectBadge = isset($p['badge']) && is_string($p['badge']) ? trim($p['badge']) : '';
    ?>
    <div class="card" data-reveal>
      <div class="mono n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
      <?php if ($hasProjectImage): ?>
        <div class="project-thumb"><img src="<?= e($projectImage) ?>" alt="<?= e($projectAlt) ?>" loading="lazy"></div>
      <?php endif; ?>
      <h3><?= e($p['title'] ?? '[Untitled project]') ?></h3>
      <div class="k"><?= e($p['tag'] ?? '') ?></div>
      <p><?= e($p['desc'] ?? '') ?></p>
      <?php if ($points): ?><ul><?php foreach ($points as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <div class="chips" data-reveal><?php foreach ($stack as $s): ?><span><?= e($s) ?></span><?php endforeach; ?></div>
      <?php if ($hasProjectLink || $hasGithubLink || $projectBadge !== ''): ?>
        <div class="project-links">
          <?php if ($hasProjectLink): ?>
            <a class="project-btn primary mono" href="<?= e($projectLink) ?>" target="_blank" rel="noopener noreferrer">Live Demo ↗</a>
          <?php elseif ($projectBadge !== ''): ?>
            <span class="project-badge mono"><?= e($projectBadge) ?></span>
          <?php endif; ?>
          <?php if ($hasGithubLink): ?>
            <a class="project-btn mono" href="<?= e($githubLink) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="creative" aria-labelledby="creative-title"><div class="wrap">
  <div class="mono label" data-reveal>02 / Creative Work</div>
  <h2 id="creative-title" data-reveal>A little beyond the browser</h2>
  <div class="pill filter-tabs" role="group" aria-label="Filter creative work" data-reveal>
    <button class="on" type="button" data-filter="all" aria-pressed="true">All</button>
    <button type="button" data-filter="photo" aria-pressed="false">Photography</button>
    <button type="button" data-filter="video" aria-pressed="false">Video</button>
    <button type="button" data-filter="design" aria-pressed="false">Graphic Design</button>
  </div>
  <div class="creative-grid" id="creative-grid">
    <?php foreach ($creativeItems as $item):
      if (!is_array($item)) continue;
      $category = $item['category'] ?? '';
      if (!in_array($category, ['photo', 'video', 'design'], true)) continue;
      $title = $item['title'] ?? '[Untitled creative work]';
      $image = $item['image'] ?? '';
      $videoDetails = $category === 'video' ? creative_video_details($item['video'] ?? '') : null;
      if ($category === 'video' && $videoDetails === null) continue;
      if ($category !== 'video' && !is_creative_image_path($image)) continue;
      $poster = is_creative_image_path($item['poster'] ?? '') ? $item['poster'] : '';
      $description = $item['description'] ?? '';
      $alt = $item['alt'] ?? $title;
      $categoryLabel = ['photo' => 'Photography', 'video' => 'Video', 'design' => 'Graphic Design'][$category];
      $duration = isset($item['duration']) && is_string($item['duration']) ? trim($item['duration']) : '';
    ?>
    <article class="card creative-card" data-category="<?= e($category) ?>" data-reveal>
      <?php if ($category === 'video'): ?>
        <button class="creative-thumb video-thumb video-trigger" type="button" data-video-type="<?= e($videoDetails['type']) ?>" data-video-src="<?= e($videoDetails['src']) ?>" data-video-title="<?= e($title) ?>" aria-label="<?= e('Play video: ' . $title) ?>">
          <?php if ($poster !== ''): ?>
            <img src="<?= e($poster) ?>" alt="<?= e($title . ' video thumbnail') ?>" loading="lazy">
          <?php elseif ($videoDetails['type'] === 'youtube'): ?>
            <img class="youtube-thumb" src="<?= e($videoDetails['thumbnail']) ?>" data-fallback="<?= e($videoDetails['fallback']) ?>" alt="<?= e($title . ' video thumbnail') ?>" loading="lazy">
          <?php elseif ($videoDetails['type'] === 'local'): ?>
            <video class="video-preview" preload="metadata" muted playsinline src="<?= e($videoDetails['src'] . '#t=0.5') ?>" aria-hidden="true"></video>
          <?php else: ?>
            <span class="video-placeholder"><?= e($title) ?></span>
          <?php endif; ?>
          <span class="play-icon" aria-hidden="true">▶</span>
          <?php if ($duration !== ''): ?><span class="video-duration"><?= e($duration) ?></span><?php endif; ?>
        </button>
      <?php else: ?>
        <button class="creative-thumb lightbox-trigger" type="button" data-image="<?= e($image) ?>" data-alt="<?= e($alt) ?>" aria-label="<?= e('Enlarge image: ' . $title) ?>">
          <img src="<?= e($image) ?>" alt="<?= e($alt) ?>" loading="lazy">
        </button>
      <?php endif; ?>
      <h3><?= e($title) ?></h3>
      <div class="chips" data-reveal><span><?= e($categoryLabel) ?></span></div>
      <?php if (is_string($description) && trim($description) !== ''): ?><p><?= e($description) ?></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>

<dialog class="lightbox" id="lightbox" aria-label="Media preview">
  <button class="lightbox-close" type="button" aria-label="Close media preview">×</button>
  <img id="lightbox-image" alt="" hidden>
  <div class="lightbox-media" id="lightbox-media" hidden></div>
  <p class="lightbox-status" id="lightbox-status" role="status" aria-live="polite"></p>
</dialog>

<section id="skills"><div class="wrap">
  <div class="mono label" data-reveal>03 / Skills</div>
  <h2 data-reveal>Tools I work with</h2>
  <div class="skills">
    <?php foreach ($skills as $group => $items): ?>
    <?php if (!is_array($items)) continue; ?>
    <div data-reveal>
      <h4 class="mono"><?= e($group) ?></h4>
      <div class="chips" data-reveal><?php foreach ($items as $it): ?><span data-reveal="chip"><?= e($it) ?></span><?php endforeach; ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="contact"><div class="wrap">
  <div class="mono label" data-reveal>04 / Contact</div>
  <h2 data-reveal>Let’s work together</h2>
  <div class="contact" data-reveal><ul>
    <li><?= e($cfg['course'] ?? '[Your course]') ?> — <?= e($cfg['school'] ?? '[Your school]') ?></li>
    <li>Email: <?php if ($hasEmail): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php else: ?><?= e($email) ?><?php endif; ?></li>
    <li>GitHub: <?php if ($hasGithub): ?><a href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer"><?= e($github) ?></a><?php else: ?><?= e($github) ?><?php endif; ?></li>
  </ul><?php if (file_exists(__DIR__ . '/assets/cv.pdf')): ?><p><a class="btn p" href="<?= e('assets/cv.pdf') ?>" download>Download CV</a></p><?php endif; ?></div>
</div></section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
