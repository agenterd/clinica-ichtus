<?php
/** @var IchtusCms $cms */

$youtubeVideos = $cms->homeYoutubeVideos();
if ($youtubeVideos === []) {
    return;
}

$youtubeChannel = $cms->setting('youtube', 'https://www.youtube.com/@clinicaichtus');
$areaFilters = $cms->homeYoutubeAreaFilters($youtubeVideos);
$listId = 'homeYoutubeList';
?>
<aside class="specialty-youtube-panel specialty-youtube-panel--home reveal reveal-delay-1" id="homeYoutubePanel" aria-label="Nuestro canal de YouTube">
  <div class="specialty-youtube-panel-head">
    <div class="specialty-youtube-panel-brand">
      <span class="specialty-youtube-panel-icon" aria-hidden="true"><i class="bi bi-youtube"></i></span>
      <div>
        <h2 class="specialty-youtube-panel-title">Nuestro canal de YouTube</h2>
        <p class="specialty-youtube-panel-tag">CLÍNICA ICHTUS</p>
      </div>
    </div>
    <a href="<?= $cms->e($youtubeChannel) ?>" class="specialty-youtube-panel-link" target="_blank" rel="noopener"><i class="bi bi-youtube"></i> Ver canal</a>
  </div>

  <div class="home-youtube-filters specialty-subnav specialty-subnav--topics mb-3" role="tablist" aria-label="Filtrar videos por área">
    <button type="button" class="specialty-topic-pill active" data-youtube-area-filter="all" aria-pressed="true">Todos</button>
    <?php foreach ($areaFilters as $filter): ?>
      <button type="button" class="specialty-topic-pill" data-youtube-area-filter="<?= $cms->e($filter['slug']) ?>" aria-pressed="false"><?= $cms->e($filter['title']) ?></button>
    <?php endforeach; ?>
  </div>

  <div class="specialty-youtube-list" id="<?= $cms->e($listId) ?>">
    <?php foreach ($youtubeVideos as $vid):
        $ytId = (string) ($vid['youtube_id'] ?? '');
        if ($ytId === '') {
            continue;
        }
        $areaSlug = (string) ($vid['area_slug'] ?? '');
        $thumbPrimary = 'https://i.ytimg.com/vi/'.$ytId.'/hqdefault.jpg';
        $thumbFallback = 'https://i.ytimg.com/vi/'.$ytId.'/mqdefault.jpg';
        $href = 'https://www.youtube.com/shorts/'.$cms->e($ytId);
        $imgAlt = trim(($vid['title'] ?? '').' — '.($vid['topic_title'] ?? ''));
        ?>
      <a class="specialty-youtube-card" href="<?= $href ?>" target="_blank" rel="noopener noreferrer" data-area-slug="<?= $cms->e($areaSlug) ?>">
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
