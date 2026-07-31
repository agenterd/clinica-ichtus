<?php
/**
 * Grid de tarjetas de profesionales (foto real o placeholder.webp de marca).
 *
 * @var IchtusCms $cms
 * @var array<string, array<int, array<string, mixed>>> $grouped
 */
foreach ($grouped as $areaKey => $pros):
    ?>
    <h3 class="section-subtitle reveal mt-5 mb-4"><?= $cms->e($cms->professionalAreaLabel($areaKey)) ?></h3>
    <div class="row">
      <?php foreach ($pros as $i => $pro):
          $photo = $cms->professionalPhoto($pro);
          $delayClass = $i % 4 > 0 ? ' reveal-delay-'.min($i % 4, 3) : '';
          ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="pro-card reveal<?= $delayClass ?>">
            <div class="pro-card-photo">
              <img
                src="<?= $cms->e($photo['src']) ?>"
                alt="<?= $cms->e($pro['name']) ?>"
                loading="lazy"
                <?php if ($photo['is_placeholder']): ?>class="pro-card-photo--placeholder"<?php endif; ?>
              >
            </div>
            <div class="pro-card-body">
              <h5><?= $cms->e($pro['name']) ?></h5>
              <?php if (! empty($pro['role'])): ?>
                <p class="pro-card-role"><?= $cms->e($pro['role']) ?></p>
              <?php endif; ?>
              <?php if (! empty($pro['rut'])): ?>
                <p class="pro-card-rut">RUT: <?= $cms->e($pro['rut']) ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
endforeach;
