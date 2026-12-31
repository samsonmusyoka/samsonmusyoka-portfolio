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
    <div class="availability"><span class="status-dot"></span><?= e(config('profile.availability')) ?></div>
    <p class="eyebrow">Cloud Engineer · Automation Expert · ICT Consultant</p>
    <h1>I design, automate and secure <span>cloud infrastructure</span> that lets teams ship faster.</h1>
    <p class="lead">Kenya-based and working worldwide. I help ambitious teams build reliable cloud platforms, eliminate repetitive operations and make confident technology decisions.</p>
    <div class="hero-actions"><a class="button" href="/contact">Book a consultation <span aria-hidden="true">↗</span></a><a class="button button-ghost" href="/projects">View projects</a></div>
    <div class="hero-metrics"><div><strong data-counter="38" data-suffix="%">38%</strong><span>Cloud cost reduction</span></div><div><strong data-counter="99.95" data-suffix="%">99.95%</strong><span>Platform uptime delivered</span></div><div><strong data-counter="40" data-suffix="k+">40k+</strong><span>Messages automated monthly</span></div></div>
  </div>
  <div class="hero-controls"><button class="hero-control" type="button" data-toggle-animation aria-pressed="true" title="Toggle animated background">▶</button><button class="hero-control" type="button" data-toggle-data aria-pressed="false" title="Toggle low data mode">↓</button></div>
</section>
<section class="trust-bar" aria-label="Technologies"><div class="container trust-inner"><span class="trust-label">Built with trusted platforms</span><div class="tech-list"><span>AWS</span><span>Microsoft Azure</span><span>Google Cloud</span><span>Kubernetes</span><span>Terraform</span><span>n8n</span><span>Python</span><span>GitHub Actions</span></div></div></section>
<section class="section" id="services"><div class="container"><div class="section-head"><div><p class="eyebrow">What I do</p><h2>Technical depth.<br>Business-focused outcomes.</h2></div><p>From cloud foundations to everyday workflows, I connect the right systems and make them easier to run.</p></div><div class="grid-3"><?php foreach ($services as $service): require __DIR__ . '/../partials/service-card.php'; endforeach; ?></div></div></section>
<section class="section section-soft" id="projects"><div class="container"><div class="section-head"><div><p class="eyebrow">Selected work</p><h2>Projects with measurable impact.</h2></div><a class="button button-ghost" href="/projects">All projects</a></div><div class="grid-3"><?php foreach ($projects as $project): require __DIR__ . '/../partials/project-card.php'; endforeach; ?></div></div></section>
<section class="section"><div class="container"><div class="metrics-strip" data-reveal><div class="metric"><strong data-counter="38" data-suffix="%">38%</strong><span>Average cloud run-rate reduction</span></div><div class="metric"><strong data-counter="14" data-suffix="h">14h</strong><span>Saved weekly through automation</span></div><div class="metric"><strong data-counter="99.95" data-suffix="%">99.95%</strong><span>Uptime on Kubernetes migration</span></div><div class="metric"><strong data-counter="120">120</strong><span>ISO 27001 controls assessed</span></div></div></div></section>
<section class="section section-soft"><div class="container"><div class="section-head"><div><p class="eyebrow">Client feedback</p><h2>Trusted to make complex things clear.</h2></div><p>Sample testimonials are clearly replaceable in the CMS. No ratings are published as search reviews.</p></div><div class="quote-grid"><?php foreach (array_slice($testimonials, 0, 3) as $index => $testimonial): ?><figure class="quote" data-reveal><blockquote>“<?= e($testimonial['quote']) ?>”</blockquote><figcaption><span class="avatar" aria-hidden="true"><?= e(mb_substr($testimonial['client_name'], 0, 1)) ?></span><div><strong><?= e($testimonial['client_name']) ?></strong><span><?= e($testimonial['role']) ?>, <?= e($testimonial['company']) ?></span></div></figcaption></figure><?php endforeach; ?></div></div></section>
<section class="section" id="insights"><div class="container"><div class="section-head"><div><p class="eyebrow">Latest insights</p><h2>Practical ideas for better systems.</h2></div><a class="button button-ghost" href="/blog">Read the blog</a></div><div class="grid-3"><?php foreach ($posts as $post): require __DIR__ . '/../partials/post-card.php'; endforeach; ?></div></div></section>
<section class="section section-soft" id="faq"><div class="container detail-grid"><div><p class="eyebrow">Common questions</p><h2>Clear answers before we start.</h2><p class="lead">Cloud, automation and consulting explained without the jargon.</p></div><div class="faq-list"><?php foreach ($faqs as $faq): ?><details class="faq-item"><summary><?= e($faq['question']) ?></summary><div class="faq-answer"><p><?= e($faq['answer']) ?></p></div></details><?php endforeach; ?></div></div></section>
<?php require __DIR__ . '/../partials/cta.php'; ?>
