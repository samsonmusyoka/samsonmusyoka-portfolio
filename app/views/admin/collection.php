<?php
$columns = match ($type) {
  'projects' => ['title' => 'Title', 'client' => 'Client', 'year' => 'Year', 'is_published' => 'Status'],
  'posts' => ['title' => 'Title', 'author' => 'Author', 'published_at' => 'Published', 'is_published' => 'Status'],
  'services' => ['title' => 'Title', 'slug' => 'Slug', 'sort_order' => 'Order', 'is_published' => 'Status'],
  'testimonials' => ['client_name' => 'Client', 'company' => 'Company', 'role' => 'Role', 'is_published' => 'Status'],
  'faqs' => ['question' => 'Question', 'category' => 'Category', 'sort_order' => 'Order', 'is_published' => 'Status'],
};
?>
<div class="page-head"><div><h1><?= e($title) ?></h1><p>Create, edit, preview and publish website content.</p></div><a class="button" href="/admin/<?= e($type) ?>/new">+ New <?= e(strtolower($title)) ?></a></div>
<div class="table-wrap"><table><thead><tr><?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th>Actions</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><?php foreach ($columns as $field => $label): ?><td><?php if ($field === 'is_published'): ?><span class="badge <?= !empty($item[$field]) ? 'badge-published' : 'badge-draft' ?>"><?= !empty($item[$field]) ? 'Published' : 'Draft' ?></span><?php elseif ($field === 'published_at'): ?><?= e($item[$field] ? date('j M Y', strtotime((string)$item[$field])) : '—') ?><?php else: ?><?= e($item[$field] ?? '—') ?><?php endif; ?></td><?php endforeach; ?><td><div class="actions"><a class="button button-small button-ghost" href="/admin/<?= e($type) ?>/<?= e($item['id']) ?>/edit">Edit</a><a class="button button-small button-ghost" href="/admin/<?= e($type) ?>/<?= e($item['id']) ?>/preview">Preview</a><form method="post" action="/admin/<?= e($type) ?>/<?= e($item['id']) ?>/delete" data-confirm="Delete this record permanently?"><?= App\Core\CSRF::field() ?><button class="button button-small button-danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table><?php if (!$items): ?><div class="empty">No records yet.</div><?php endif; ?></div>
