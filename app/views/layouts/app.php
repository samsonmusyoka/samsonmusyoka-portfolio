<?php
$site = App\Models\Homepage::get();
$brand = $site['brand'];
$social = $site['social'];
$navigation = $site['navigation'];
$flashes = flashes();
require_once __DIR__ . '/../partials/head.php';
?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" data-header>
  <div class="container nav-wrap">
    <a class="brand" href="/" aria-label="<?= e($brand['name']) ?> home">
      <span class="brand-mark"><img src="<?= e($brand['logo']) ?>" alt="" width="42" height="42"></span>
      <span><?= e($brand['name']) ?><span class="brand-role"><?= e($brand['role']) ?></span></span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
      <span class="sr-only">Open navigation</span><span></span><span></span><span></span>
    </button>
    <nav id="primary-nav" class="primary-nav" aria-label="Primary navigation" data-nav>
      <a href="/services" <?= nav_active('/services') ?>><?= e($navigation['services']) ?></a>
      <a href="/projects" <?= nav_active('/projects') ?>><?= e($navigation['projects']) ?></a>
      <a href="/about" <?= nav_active('/about') ?>><?= e($navigation['about']) ?></a>
      <a href="/blog" <?= nav_active('/blog') ?>><?= e($navigation['blog']) ?></a>
      <a href="/contact" <?= nav_active('/contact') ?>><?= e($navigation['contact']) ?></a>
      <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch colour theme"><span aria-hidden="true">◐</span></button>
      <a class="button button-small" href="<?= e($brand['nav_cta_url']) ?>"><?= e($brand['nav_cta_label']) ?></a>
    </nav>
  </div>
</header>
<main id="main"><?= $content ?></main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <a class="brand footer-brand" href="/"><span class="brand-mark"><img src="<?= e($brand['logo']) ?>" alt="" width="42" height="42"></span><span><?= e($brand['name']) ?></span></a>
      <p><?= nl2br(e($brand['footer_description'])) ?></p>
      <p><a href="mailto:<?= e($brand['email']) ?>"><?= e($brand['email']) ?></a></p>
    </div>
    <div><h2><?= e($brand['footer_explore_heading']) ?></h2><ul><li><a href="/services"><?= e($navigation['services']) ?></a></li><li><a href="/projects"><?= e($navigation['projects']) ?></a></li><li><a href="/case-studies"><?= e($brand['footer_case_studies_label']) ?></a></li><li><a href="/blog"><?= e($navigation['blog']) ?></a></li></ul></div>
    <div><h2><?= e($brand['footer_connect_heading']) ?></h2><ul><li><a href="/about"><?= e($navigation['about']) ?></a></li><li><a href="/contact"><?= e($navigation['contact']) ?></a></li><li><a href="/faq"><?= e($brand['footer_faq_label']) ?></a></li><li><a href="/cv"><?= e($brand['footer_cv_label']) ?></a></li></ul></div>
    <div><h2><?= e($brand['footer_social_heading']) ?></h2><ul>
      <?php foreach (['linkedin' => 'LinkedIn', 'github' => 'GitHub', 'x' => 'X', 'youtube' => 'YouTube', 'credly' => 'Credly'] as $key => $label): ?><?php if (!empty($social[$key])): ?><li><a href="<?= e($social[$key]) ?>" rel="noopener"><?= e($label) ?></a></li><?php endif; ?><?php endforeach; ?>
      <li><a href="/rss"><?= e($brand['footer_rss_label']) ?></a></li>
    </ul></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> <?= e($brand['name']) ?>. All rights reserved.</span><span><a href="/privacy">Privacy</a> · <a href="/terms">Terms</a></span></div>
  <div class="container" style="margin-top:28px;padding-top:24px;border-top:1px solid var(--line)"><form method="post" action="/newsletter" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end"><?= App\Core\CSRF::field() ?><div class="field" style="min-width:240px;flex:1"><label for="newsletter-email"><?= e($brand['newsletter_heading']) ?></label><input id="newsletter-email" name="email" type="email" required maxlength="190" autocomplete="email" placeholder="<?= e($brand['newsletter_placeholder']) ?>"></div><button class="button" type="submit"><?= e($brand['newsletter_button_label']) ?></button></form></div>
</footer>
<div class="toast-region" aria-live="polite" data-toast-region></div>
<?php require_once __DIR__ . '/../partials/scripts.php'; ?>
