<?php
/** @var IchtusCms $cms */
$areaSlug = $specialtyArea ?? 'dental';
$topics = $cms->specialtyTopics($areaSlug);
if ($topics === []) {
    require_once __DIR__.'/../specialty-cards.php';
    $topics = array_map(
        fn (array $t): array => ['anchor_id' => $t['id'], 'title' => $t['title'], 'body_html' => ''],
        $areaSlug === 'medicina' ? ichtus_medicina_specialty_topics() : ichtus_dental_specialty_topics()
    );
}
$accordionId = $areaSlug === 'medicina' ? 'accordionMedicina' : 'accordionDental';
$youtubeVideos = $cms->specialtyYoutubeVideosForArea($areaSlug);
$youtubeChannel = $cms->setting('youtube', 'https://www.youtube.com/@clinicaichtus');
?>
          <div class="row g-4 specialty-layout-with-videos">
            <div class="col-lg-7 col-xl-8">
          <ul class="specialty-list mb-4">
            <?php foreach ($topics as $topic): ?>
              <li><?= $cms->e($topic['title'] ?? '') ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="accordion specialty-accordion" id="<?= $cms->e($accordionId) ?>">
            <?php foreach ($topics as $i => $topic):
                $anchor = $topic['anchor_id'] ?? '';
                $open = $i === 0;
                ?>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button<?= $open ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $cms->e($anchor) ?>" aria-expanded="<?= $open ? 'true' : 'false' ?>"><?= $cms->e($topic['title'] ?? '') ?></button>
                </h2>
                <div id="<?= $cms->e($anchor) ?>" class="accordion-collapse collapse<?= $open ? ' show' : '' ?>" data-bs-parent="#<?= $cms->e($accordionId) ?>">
                  <div class="accordion-body"><?= $topic['body_html'] ?? '' ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
            </div>
            <?php if ($youtubeVideos !== []): ?>
            <div class="col-lg-5 col-xl-4">
              <aside class="specialty-youtube-panel reveal" aria-label="Videos de especialidades">
                <div class="specialty-youtube-panel-head">
                  <div class="specialty-youtube-panel-brand">
                    <span class="specialty-youtube-panel-icon" aria-hidden="true"><i class="bi bi-play-btn-fill"></i></span>
                    <div>
                      <h2 class="specialty-youtube-panel-title">Nuestro canal de YouTube</h2>
                      <p class="specialty-youtube-panel-tag">CLÍNICA ICHTUS</p>
                    </div>
                  </div>
                  <a href="<?= $cms->e($youtubeChannel) ?>" class="specialty-youtube-panel-link" target="_blank" rel="noopener"><i class="bi bi-youtube"></i> Ver canal</a>
                </div>
                <div class="specialty-youtube-list" id="specialtyYoutubeList">
                  <?php foreach ($youtubeVideos as $vid):
                      $ytId = (string) ($vid['youtube_id'] ?? '');
                      $anchor = (string) ($vid['anchor_id'] ?? '');
                      $thumbPrimary = 'https://i.ytimg.com/vi/'.$ytId.'/hqdefault.jpg';
                      $thumbFallback = 'https://i.ytimg.com/vi/'.$ytId.'/mqdefault.jpg';
                      $href = 'https://www.youtube.com/shorts/'.$cms->e($ytId);
                      $imgAlt = trim(($vid['title'] ?? '').' — '.($vid['topic_title'] ?? ''));
                      ?>
                    <a class="specialty-youtube-card" href="<?= $href ?>" target="_blank" rel="noopener noreferrer" data-topic-anchor="<?= $cms->e($anchor) ?>">
                      <div class="specialty-youtube-card-thumb">
                        <img src="<?= $cms->e($thumbPrimary) ?>" alt="<?= $cms->e($imgAlt) ?>" loading="lazy" decoding="async" referrerpolicy="no-referrer" width="480" height="360" onerror="this.onerror=null;this.src='<?= $cms->e($thumbFallback) ?>';">
                        <span class="specialty-youtube-card-play" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                      </div>
                      <div class="specialty-youtube-card-body">
                        <span class="specialty-youtube-card-topic"><?= $cms->e($vid['topic_title'] ?? '') ?></span>
                        <span class="specialty-youtube-card-title"><?= $cms->e($vid['title'] ?? '') ?></span>
                        <?php if (! empty($vid['professional_name'])): ?>
                          <span class="specialty-youtube-card-pro"><?= $cms->e((string) $vid['professional_name']) ?></span>
                        <?php endif; ?>
                      </div>
                    </a>
                  <?php endforeach; ?>
                </div>
              </aside>
            </div>
            <?php endif; ?>
          </div>
