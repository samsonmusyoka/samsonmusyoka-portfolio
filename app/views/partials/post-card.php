<article class="card post-card" data-reveal>
  <a href="/blog/<?= e($post['slug']) ?>"><img src="<?= e($post['cover_image'] ?: '/assets/img/blog/onboarding.svg') ?>" alt="<?= e($post['title']) ?> article illustration" width="640" height="360" loading="lazy"></a>
  <div class="post-body"><div class="post-date"><time datetime="<?= e($post['published_at']) ?>"><?= date('j M Y', strtotime((string)$post['published_at'])) ?></time> · <?= e($post['author']) ?></div><h3><a href="/blog/<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3><p><?= e($post['excerpt']) ?></p><a class="text-link" href="/blog/<?= e($post['slug']) ?>">Read article →</a></div>
</article>
