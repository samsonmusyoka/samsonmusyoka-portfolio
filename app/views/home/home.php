<?php $heroContent = $homepage['hero']; ?>
<section class="hero" data-hero>
  <div class="hero-fallback" aria-hidden="true"></div>
  <?php
    $heroVideo = $hero['filename'] ?? '/assets/video/hero-cloud.webm';
    $heroPoster = $hero['poster_filename'] ?? '/assets/posters/hero-cloud.jpg';
    $heroMp4 = str_ends_with($heroVideo, '.webm') ? substr($heroVideo, 0, -5) . '.mp4' : $heroVideo;
    $heroRoot = dirname(__DIR__, 3);
  ?>
  <video class="hero-media" data-hero-video autoplay muted loop playsinline preload="metadata" poster="<?= e($heroPoster) ?>" width="1920" height="1080" aria-hidden="true" tabindex="-1">
    <source src="<?= e($heroVideo) ?>" type="<?= str_ends_with($heroVideo, '.webm') ? 'video/webm' : 'video/mp4' ?>">
    <?php if ($heroMp4 !== $heroVideo && is_file($heroRoot . '/public' . $heroMp4)): ?><source src="<?= e($heroMp4) ?>" type="video/mp4"><?php endif; ?>
  </video>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="container hero-content">
    <?php if (!empty($heroContent['availability'])): ?><div class="availability"><span class="status-dot"></span><?= e($heroContent['availability']) ?></div><?php endif; ?>
    <?php if (!empty($heroContent['eyebrow'])): ?><p class="eyebrow"><?= e($heroContent['eyebrow']) ?></p><?php endif; ?>
    <h1><?= e($heroContent['heading_before'] ?? '') ?><?php if (!empty($heroContent['heading_highlight'])): ?> <span><?= e($heroContent['heading_highlight']) ?></span><?php endif; ?><?php if (!empty($heroContent['heading_after'])): ?> <?= e($heroContent['heading_after']) ?><?php endif; ?></h1>
    <?php if (!empty($heroContent['subheading'])): ?><p class="lead"><?= e($heroContent['subheading']) ?></p><?php endif; ?>
    <div class="hero-actions"><?php if (!empty($heroContent['primary_cta_label']) && !empty($heroContent['primary_cta_url'])): ?><a class="button" href="<?= e($heroContent['primary_cta_url']) ?>"><?= e($heroContent['primary_cta_label']) ?> <span aria-hidden="true">↗</span></a><?php endif; ?><?php if (!empty($heroContent['secondary_cta_label']) && !empty($heroContent['secondary_cta_url'])): ?><a class="button button-ghost" href="<?= e($heroContent['secondary_cta_url']) ?>"><?= e($heroContent['secondary_cta_label']) ?></a><?php endif; ?></div>
    <?php if (!empty($heroContent['metrics'])): ?><div class="hero-metrics"><?php foreach ($heroContent['metrics'] as $metric): ?><div><strong data-counter="<?= e($metric['value'] ?? '0') ?>" data-suffix="<?= e($metric['suffix'] ?? '') ?>"><?= e($metric['value'] ?? '') ?><?= e($metric['suffix'] ?? '') ?></strong><span><?= e($metric['label'] ?? '') ?></span></div><?php endforeach; ?></div><?php endif; ?>
  </div>
  <div class="hero-controls"><button class="hero-control" type="button" data-toggle-animation aria-pressed="true" title="Toggle animated background">▶</button><button class="hero-control" type="button" data-toggle-data aria-pressed="false" title="Toggle low data mode">↓</button></div>
</section>
<?php foreach ($sections as $sectionKey => $section): ?>
  <?php if (empty($section['enabled'])) continue; ?>
  <?php $partial = __DIR__ . '/sections/' . $sectionKey . '.php'; ?>
  <?php if (is_file($partial)) require $partial; ?>
<?php endforeach; ?>
