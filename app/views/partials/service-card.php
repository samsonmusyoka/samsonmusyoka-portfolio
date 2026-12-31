<article class="card" data-reveal>
  <div class="card-icon" aria-hidden="true"><?= $service['icon'] === 'automation' ? '⌁' : ($service['icon'] === 'consulting' ? '◇' : '☁') ?></div>
  <h3><a href="/services/<?= e($service['slug']) ?>"><?= e($service['title']) ?></a></h3>
  <p><?= e($service['summary']) ?></p>
  <ul class="check-list"><?php foreach (array_slice(json_decode((string)$service['deliverables'], true) ?: [], 0, 3) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
  <p><a class="text-link" href="/services/<?= e($service['slug']) ?>">Explore <?= e(strtolower($service['title'])) ?> →</a></p>
</article>
