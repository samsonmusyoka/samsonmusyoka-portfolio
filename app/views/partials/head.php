<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<link rel="canonical" href="<?= e($seo['canonical']) ?>">
<?php if (!empty($seo['noindex'])): ?><meta name="robots" content="noindex,nofollow"><?php else: ?><meta name="robots" content="index,follow,max-image-preview:large"><?php endif; ?>
<meta name="author" content="Samson Musyoka">
<meta name="theme-color" content="#07111f">
<meta property="og:type" content="<?= e($seo['type'] ?? 'website') ?>">
<meta property="og:site_name" content="Samson Musyoka">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:url" content="<?= e($seo['canonical']) ?>">
<meta property="og:image" content="<?= e($seo['og_image']) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['title']) ?>">
<meta name="twitter:description" content="<?= e($seo['description']) ?>">
<meta name="twitter:image" content="<?= e($seo['og_image']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="icon" href="<?= e(App\Models\Homepage::get()['brand']['logo']) ?>">
<link rel="stylesheet" href="<?= asset('assets/css/site.min.css') ?>">
<link rel="alternate" type="application/rss+xml" title="Samson Musyoka insights" href="<?= url('/rss') ?>">
<?php if (($seo['canonical'] ?? '') === url('/')): ?><link rel="preload" as="image" href="/assets/posters/hero-cloud.jpg" fetchpriority="high"><?php endif; ?>
<?php
if (empty($schema)) {
    $schemaService = new App\Services\SchemaService();
    $schemaPath = current_path();
    $schemaCrumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
    ];
    if ($schemaPath !== '/') {
        $schemaCrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $seo['title'], 'item' => $seo['canonical']];
    }
    $schema = App\Services\SchemaService::script($schemaService->pageGraph('WebPage', [
        'path' => $schemaPath,
        'title' => $seo['title'],
        'breadcrumbs' => $schemaCrumbs,
    ]));
}
?>
<?= $schema ?>
<script>document.documentElement.dataset.theme=localStorage.getItem('sm-theme')||'dark';</script>
