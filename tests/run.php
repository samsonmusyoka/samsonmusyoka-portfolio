<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/helpers.php';
ob_start();

use App\Core\CSRF;
use App\Core\Router;
use App\Core\Sitemap;
use App\Core\SEO;
use App\Core\Validator;
use App\Models\Homepage;
use App\Services\LoginThrottler;
use App\Services\SchemaService;

$failures = [];
$checks = 0;
function check(bool $condition, string $label): void
{
    global $failures, $checks;
    $checks++;
    if (!$condition) $failures[] = $label;
    echo ($condition ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
}

$_SESSION['_csrf_token'] = str_repeat('a', 64);
check(CSRF::validate(str_repeat('a', 64)), 'CSRF accepts the session token');
check(!CSRF::validate(str_repeat('b', 64)), 'CSRF rejects an invalid token');
check(!CSRF::validate(null), 'CSRF rejects a missing token');

$validator = (new Validator())->required('name', '', 'Name')->email('email', 'not-an-email');
check(!$validator->passes(), 'Validator rejects missing name and invalid email');
check($validator->errors()['name'][0] === 'Name is required.', 'Validator returns field-level errors');

check(SEO::title(str_repeat('x', 100)) !== str_repeat('x', 100), 'SEO truncates long titles');
check(mb_strlen(SEO::description(str_repeat('y', 200))) <= 160, 'SEO truncates long descriptions');

check(LoginThrottler::nextAttempts(4) === 5, 'Login throttle increments failures');
check(LoginThrottler::shouldLock(5), 'Login throttle locks after five failures');
check(!LoginThrottler::shouldLock(4), 'Login throttle does not lock before five failures');
check(!LoginThrottler::isLocked(null), 'Login throttle accepts an unlocked account');
check(LoginThrottler::isLocked(gmdate('Y-m-d H:i:s', time() + 30)), 'Login throttle detects a future lock');

$homepageDefaults = Homepage::defaults();
check($homepageDefaults['brand']['logo'] === '/assets/img/brand-logo.png', 'Homepage defaults use the uploaded brand logo');
check($homepageDefaults['social']['github'] === 'https://github.com/samsonmusyoka', 'Homepage defaults use the correct GitHub URL');
check($homepageDefaults['social']['x'] === 'https://x.com/skmusyoka_', 'Homepage defaults use the correct X URL');
check(str_contains(Homepage::heroHeading($homepageDefaults), 'cloud infrastructure'), 'Homepage heading helper composes editable headline parts');
$ordered = Homepage::orderedSections(['sections' => [
    'cta' => ['enabled' => true, 'order' => 70],
    'trust' => ['enabled' => true, 'order' => 5],
    'services' => ['enabled' => true, 'order' => 10],
]]);
check(array_key_first($ordered) === 'trust', 'Homepage sections sort by editable order');

$router = new Router();
$router->add('GET', '/projects/[a-z0-9-]+', static fn(\App\Core\Request $request, string $slug): string => 'project:' . $slug);
ob_start();
$router->dispatch('GET', '/projects/multi-cloud-landing-zone');
$routeOutput = ob_get_clean();
check($routeOutput === 'project:multi-cloud-landing-zone', 'Router matches slug routes and captures parameters');

$emptyRouter = new Router();
ob_start();
$notFoundResponse = $emptyRouter->dispatch('GET', '/definitely-missing');
$notFoundOutput = ob_get_clean();
check(str_contains($notFoundOutput, '404 — Page not found'), 'Unknown routes render the helpful 404 page');
check($notFoundResponse->statusCode() === 404, 'Unknown routes return HTTP 404');

$sitemap = Sitemap::fromUrls([
    ['loc' => '/', 'lastmod' => '2026-12-31 00:00:00'],
    ['loc' => '/projects/multi-cloud-landing-zone', 'lastmod' => '2026-12-18 09:00:00'],
]);
check(str_contains($sitemap, '<loc>' . e(url('/projects/multi-cloud-landing-zone')) . '</loc>'), 'Sitemap includes absolute content URLs');
check(str_contains($sitemap, '<lastmod>'), 'Sitemap includes lastmod values');
check(str_contains($sitemap, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'), 'Sitemap uses the correct namespace');

$schemaService = new SchemaService();
$graph = $schemaService->homeGraph(
    ['name' => 'Samson Musyoka', 'title' => 'Cloud Engineer, Automation Expert & ICT Consultant', 'email' => 'hello@samsonmusyoka.dev', 'socials' => '{}'],
    [['slug' => 'cloud-engineering', 'title' => 'Cloud Engineering', 'summary' => 'Cloud services', 'deliverables' => '[]']],
    [['question' => 'Test question?', 'answer' => 'Test answer.']]
);
$types = array_column($graph['@graph'], '@type');
check(in_array('Person', $types, true), 'Homepage graph contains Person');
check(in_array('ProfessionalService', $types, true), 'Homepage graph contains ProfessionalService');
check(in_array('WebSite', $types, true), 'Homepage graph contains WebSite');
check(in_array('FAQPage', $types, true), 'Homepage graph contains FAQPage');
$script = SchemaService::script($graph);
preg_match('/<script type="application\/ld\+json">(.*)<\/script>/s', $script, $match);
$decoded = json_decode($match[1] ?? '', true);
check(is_array($decoded) && $decoded['@context'] === 'https://schema.org', 'JSON-LD script contains valid JSON');
check(!str_contains($script, '</script><script>'), 'JSON-LD is escaped against script breakout');

echo PHP_EOL . $checks . ' checks, ' . count($failures) . ' failures.' . PHP_EOL;
ob_end_flush();
exit($failures ? 1 : 0);
