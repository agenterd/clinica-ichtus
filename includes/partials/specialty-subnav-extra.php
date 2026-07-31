<?php
/** @var IchtusCms $cms */
$areaSlug = $specialtyArea ?? 'dental';
$topics = $cms->specialtyTopics($areaSlug);
if ($topics === []) {
    require_once __DIR__.'/../specialty-cards.php';
    $fallback = $areaSlug === 'medicina' ? ichtus_medicina_specialty_topics() : ichtus_dental_specialty_topics();
    $topics = array_map(fn (array $t): array => ['anchor_id' => $t['id'], 'title' => $t['title']], $fallback);
}
$areaLead = '';
foreach ($cms->specialtyAreas() as $a) {
    if (($a['slug'] ?? '') === $areaSlug) {
        $areaLead = (string) ($a['lead'] ?? '');
        break;
    }
}
?>
      <nav class="specialty-subnav specialty-subnav--topics reveal mt-3" aria-label="Especialidades del área" data-specialty-area-lead="<?= $cms->e($areaLead) ?>">
        <?php foreach ($topics as $i => $topic):
            $anchor = (string) ($topic['anchor_id'] ?? '');
            $summary = trim((string) ($topic['excerpt'] ?? ''));
            if ($summary === '') {
                $summary = (string) ($topic['title'] ?? '');
            }
            ?>
          <button type="button" class="specialty-topic-pill<?= $i === 0 ? ' active' : '' ?>" data-topic-target="<?= $cms->e($anchor) ?>" data-topic-summary="<?= $cms->e($summary) ?>"><?= $cms->e($topic['title'] ?? '') ?></button>
        <?php endforeach; ?>
      </nav>
