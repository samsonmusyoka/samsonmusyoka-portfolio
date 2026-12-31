<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/helpers.php';

use App\Core\DB;
use App\Core\Sitemap;
use App\Models\Homepage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Services\SchemaService;

try {
    DB::connection();
} catch (Throwable $exception) {
    fwrite(STDERR, "SKIP integration tests: database unavailable.\n");
    exit(0);
}

$failures = [];
function verify(bool $condition, string $label): void
{
    global $failures;
    echo ($condition ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
    if (!$condition) $failures[] = $label;
}

verify((int)DB::scalar('SELECT COUNT(*) FROM services WHERE is_published=1') >= 3, 'Seed contains three published services');
verify((int)DB::scalar('SELECT COUNT(*) FROM projects WHERE is_published=1') >= 6, 'Seed contains six published projects');
verify((int)DB::scalar('SELECT COUNT(*) FROM posts WHERE is_published=1') >= 3, 'Seed contains three published posts');
verify((int)DB::scalar('SELECT COUNT(*) FROM case_studies WHERE is_published=1') >= 3, 'Seed contains three case studies');
verify((int)DB::scalar('SELECT COUNT(*) FROM faqs WHERE is_published=1') >= 8, 'Seed contains eight FAQs');
verify(password_verify('ChangeMe!2026', (string)DB::scalar('SELECT password_hash FROM users WHERE email=?', ['admin@samsonmusyoka.dev'])), 'Seeded admin password verifies');
verify(Homepage::get()['brand']['logo'] === '/assets/img/brand-logo.png', 'Homepage CMS defaults load the brand logo');
verify(Homepage::get()['social']['x'] === 'https://x.com/skmusyoka_', 'Homepage CMS defaults load the correct X profile');

$sitemap = (new Sitemap())->build();
foreach (Service::published() as $service) verify(str_contains($sitemap, '/services/' . $service['slug']), 'Sitemap includes service ' . $service['slug']);
foreach (Project::published() as $project) verify(str_contains($sitemap, '/projects/' . $project['slug']), 'Sitemap includes project ' . $project['slug']);
foreach (Post::latest(20) as $post) verify(str_contains($sitemap, '/blog/' . $post['slug']), 'Sitemap includes post ' . $post['slug']);

$graph = (new SchemaService())->homeGraph();
$json = json_encode($graph, JSON_THROW_ON_ERROR);
verify(str_contains($json, 'ProfessionalService'), 'Database-driven graph contains ProfessionalService');
verify(str_contains($json, 'FAQPage'), 'Database-driven graph contains FAQPage');

exit($failures ? 1 : 0);
