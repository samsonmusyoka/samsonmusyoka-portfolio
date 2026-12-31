<?php
$value = static function (string $field, mixed $default = '') use ($item): string {
  $raw = $item[$field] ?? $default;
  if (in_array($field, ['published_at'], true) && $raw) return date('Y-m-d\TH:i', strtotime((string)$raw));
  if (in_array($field, ['tech_stack','metrics','gallery','deliverables','tags'], true) && is_string($raw)) {
    $decoded = json_decode($raw, true);
    return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  }
  return (string)$raw;
};
$publicPath = match ($type) { 'projects' => '/projects/', 'posts' => '/blog/', 'services' => '/services/', default => '' };
?>
<div class="page-head"><div><h1><?= e($title) ?></h1><p>Changes purge the public page cache automatically.</p></div><a class="button button-ghost" href="/admin/<?= e($type) ?>">← Back to list</a></div>
<form class="panel" method="post" action="/admin/<?= e($type) ?><?= isset($item['id']) ? '/' . e($item['id']) : '' ?>" enctype="multipart/form-data">
<?= App\Core\CSRF::field() ?>
<div class="form-grid">
<?php if (in_array($type, ['projects','posts','services'], true)): ?>
  <div class="field field-full"><label for="title">Title *</label><input id="title" name="title" required maxlength="220" value="<?= e($value('title')) ?>" data-slug-source="#slug"></div>
  <div class="field field-full"><label for="slug">Slug *</label><input id="slug" name="slug" required value="<?= e($value('slug')) ?>"><small>Lowercase letters, numbers and hyphens. Used in the public URL.</small></div>
<?php endif; ?>
<?php if ($type === 'projects'): ?>
  <div class="field"><label for="client">Client</label><input id="client" name="client" value="<?= e($value('client')) ?>"></div>
  <div class="field"><label for="year">Year</label><input id="year" name="year" type="number" min="2000" max="2100" value="<?= e($value('year', date('Y'))) ?>"></div>
  <div class="field"><label for="category">Category</label><input id="category" name="category" value="<?= e($value('category')) ?>"></div>
  <div class="field"><label for="service_slug">Related service slug</label><input id="service_slug" name="service_slug" value="<?= e($value('service_slug')) ?>" placeholder="cloud-engineering"></div>
  <div class="field field-full"><label for="summary">Summary *</label><textarea id="summary" name="summary" required><?= e($value('summary')) ?></textarea></div>
  <div class="field field-full"><label for="body">Project body</label><textarea id="body" name="body" class="code"><?= e($value('body')) ?></textarea><small>Markdown supported: headings, lists and fenced code blocks.</small></div>
  <div class="field"><label for="tech_stack">Tech stack (JSON array)</label><textarea id="tech_stack" name="tech_stack" class="code"><?= e($value('tech_stack')) ?></textarea></div>
  <div class="field"><label for="metrics">Metrics (JSON object)</label><textarea id="metrics" name="metrics" class="code"><?= e($value('metrics')) ?></textarea></div>
  <div class="field"><label for="live_url">Live URL</label><input id="live_url" name="live_url" type="url" value="<?= e($value('live_url')) ?>"></div>
  <div class="field"><label for="repo_url">Repository URL</label><input id="repo_url" name="repo_url" type="url" value="<?= e($value('repo_url')) ?>"></div>
  <div class="field"><label for="cover_image">Cover image upload</label><input id="cover_image" name="cover_image" type="file" accept="image/*"><small>Current: <?= e($value('cover_image') ?: 'none') ?></small></div>
  <div class="field"><label for="is_featured">Featured</label><label class="check"><input id="is_featured" name="is_featured" type="checkbox" value="1" <?= !empty($item['is_featured']) ? 'checked' : '' ?>> Show on homepage</label></div>
<?php elseif ($type === 'posts'): ?>
  <div class="field field-full"><label for="excerpt">Excerpt *</label><textarea id="excerpt" name="excerpt" required><?= e($value('excerpt')) ?></textarea></div>
  <div class="field field-full"><label for="body">Article body *</label><textarea id="body" name="body" class="code" required><?= e($value('body')) ?></textarea><small>Markdown supported. Include a table of contents with heading links for long articles.</small></div>
  <div class="field"><label for="author">Author</label><input id="author" name="author" value="<?= e($value('author', 'Samson Musyoka')) ?>"></div>
  <div class="field"><label for="tags">Tags (JSON array)</label><textarea id="tags" name="tags" class="code"><?= e($value('tags')) ?></textarea></div>
  <div class="field"><label for="cover_image">Cover image upload</label><input id="cover_image" name="cover_image" type="file" accept="image/*"></div>
  <div class="field"><label for="published_at">Publish date</label><input id="published_at" name="published_at" type="datetime-local" value="<?= e($value('published_at')) ?>"></div>
<?php elseif ($type === 'services'): ?>
  <div class="field field-full"><label for="summary">Summary *</label><textarea id="summary" name="summary" required><?= e($value('summary')) ?></textarea></div>
  <div class="field field-full"><label for="body">Service body *</label><textarea id="body" name="body" class="code" required><?= e($value('body')) ?></textarea></div>
  <div class="field"><label for="icon">Icon key</label><select id="icon" name="icon"><option value="cloud" <?= $value('icon') === 'cloud' ? 'selected' : '' ?>>Cloud</option><option value="automation" <?= $value('icon') === 'automation' ? 'selected' : '' ?>>Automation</option><option value="consulting" <?= $value('icon') === 'consulting' ? 'selected' : '' ?>>Consulting</option></select></div>
  <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" name="sort_order" type="number" value="<?= e($value('sort_order', 0)) ?>"></div>
  <div class="field field-full"><label for="deliverables">Deliverables (JSON array)</label><textarea id="deliverables" name="deliverables" class="code"><?= e($value('deliverables')) ?></textarea></div>
<?php elseif ($type === 'testimonials'): ?>
  <div class="field"><label for="client_name">Client name *</label><input id="client_name" name="client_name" required value="<?= e($value('client_name')) ?>"></div>
  <div class="field"><label for="company">Company</label><input id="company" name="company" value="<?= e($value('company')) ?>"></div>
  <div class="field"><label for="role">Role</label><input id="role" name="role" value="<?= e($value('role')) ?>"></div>
  <div class="field"><label for="rating">Rating (optional, not published as review schema)</label><input id="rating" name="rating" type="number" min="1" max="5" value="<?= e($value('rating')) ?>"></div>
  <div class="field field-full"><label for="quote">Quote *</label><textarea id="quote" name="quote" required><?= e($value('quote')) ?></textarea></div>
  <div class="field"><label for="avatar">Avatar upload</label><input id="avatar" name="avatar" type="file" accept="image/*"></div>
<?php elseif ($type === 'faqs'): ?>
  <div class="field field-full"><label for="question">Question *</label><input id="question" name="question" required value="<?= e($value('question')) ?>"></div>
  <div class="field field-full"><label for="answer">Answer *</label><textarea id="answer" name="answer" required><?= e($value('answer')) ?></textarea></div>
  <div class="field"><label for="category">Category</label><input id="category" name="category" value="<?= e($value('category', 'general')) ?>"></div>
  <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" name="sort_order" type="number" value="<?= e($value('sort_order', 0)) ?>"></div>
<?php endif; ?>
<?php if (in_array($type, ['projects','posts','services'], true)): ?>
  <div class="field field-full"><h2 style="margin-top:15px">SEO settings</h2></div>
  <div class="field"><label for="meta_title">Meta title</label><input id="meta_title" name="meta_title" maxlength="255" value="<?= e($value('meta_title')) ?>"></div>
  <div class="field"><label for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" maxlength="320"><?= e($value('meta_description')) ?></textarea></div>
  <div class="field field-full"><label for="og_image">OG image upload</label><input id="og_image" name="og_image" type="file" accept="image/*"><small>Recommended: 1200 × 630 PNG or JPG.</small></div>
<?php endif; ?>
  <div class="field"><label for="is_published">Publication</label><label class="check"><input id="is_published" name="is_published" type="checkbox" value="1" <?= !empty($item['is_published']) ? 'checked' : '' ?>> Published</label></div>
  <div class="field" style="align-self:end"><button class="button" type="submit">Save record</button></div>
</div>
</form>
<?php if (isset($item['id']) && $publicPath !== ''): ?><div class="panel"><h2>Preview</h2><a class="button button-ghost" href="/admin/<?= e($type) ?>/<?= e($item['id']) ?>/preview">Open admin preview</a> <?php if (!empty($item['is_published'])): ?><a class="button button-ghost" href="<?= e($publicPath . $item['slug']) ?>" target="_blank" rel="noopener">View public page ↗</a><?php endif; ?></div><?php endif; ?>
