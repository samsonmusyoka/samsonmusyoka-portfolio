<?php $flashes = flashes(); require_once __DIR__ . '/../partials/head.php'; ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" data-header>
  <div class="container nav-wrap">
    <a class="brand" href="/" aria-label="Samson Musyoka home">
      <span class="brand-mark" aria-hidden="true">SM</span>
      <span>Samson Musyoka<span class="brand-role">Cloud · Automation · ICT</span></span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
      <span class="sr-only">Open navigation</span><span></span><span></span><span></span>
    </button>
    <nav id="primary-nav" class="primary-nav" aria-label="Primary navigation" data-nav>
      <a href="/services" <?= nav_active('/services') ?>>Services</a>
      <a href="/projects" <?= nav_active('/projects') ?>>Projects</a>
      <a href="/about" <?= nav_active('/about') ?>>About</a>
      <a href="/blog" <?= nav_active('/blog') ?>>Blog</a>
      <a href="/contact" <?= nav_active('/contact') ?>>Contact</a>
      <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch colour theme"><span aria-hidden="true">◐</span></button>
      <a class="button button-small" href="/contact">Book a consultation</a>
    </nav>
  </div>
</header>
<main id="main"><?= $content ?></main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <a class="brand footer-brand" href="/"><span class="brand-mark" aria-hidden="true">SM</span><span>Samson Musyoka</span></a>
      <p>Cloud Engineer, Automation Expert &amp; ICT Consultant.<br>Kenya-based. Working worldwide.</p>
      <p><a href="mailto:hello@samsonmusyoka.dev">hello@samsonmusyoka.dev</a></p>
    </div>
    <div><h2>Explore</h2><ul><li><a href="/services">Services</a></li><li><a href="/projects">Projects</a></li><li><a href="/case-studies">Case studies</a></li><li><a href="/blog">Insights</a></li></ul></div>
    <div><h2>Connect</h2><ul><li><a href="/about">About</a></li><li><a href="/contact">Contact</a></li><li><a href="/faq">FAQ</a></li><li><a href="/cv">Download CV</a></li></ul></div>
    <div><h2>Elsewhere</h2><ul><li><a href="https://www.linkedin.com/in/samsonmusyoka" rel="noopener">LinkedIn</a></li><li><a href="https://github.com/samsonmusyoka" rel="noopener">GitHub</a></li><li><a href="https://x.com/samsonmusyoka" rel="noopener">X</a></li><li><a href="/rss">RSS feed</a></li></ul></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> Samson Musyoka. All rights reserved.</span><span><a href="/privacy">Privacy</a> · <a href="/terms">Terms</a></span></div>
<div class="container" style="margin-top:28px;padding-top:24px;border-top:1px solid var(--line)"><form method="post" action="/newsletter" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end"><?= App\Core\CSRF::field() ?><div class="field" style="min-width:240px;flex:1"><label for="newsletter-email">Get practical cloud &amp; automation insights</label><input id="newsletter-email" name="email" type="email" required maxlength="190" autocomplete="email" placeholder="Your email address"></div><button class="button" type="submit">Subscribe</button></form></div>
</footer>
<div class="toast-region" aria-live="polite" data-toast-region></div>
<?php require_once __DIR__ . '/../partials/scripts.php'; ?>
