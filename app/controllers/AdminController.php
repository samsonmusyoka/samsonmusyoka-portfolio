<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\DB;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;
use App\Models\Homepage;
use App\Models\Lead;
use App\Models\MediaAsset;
use App\Models\Setting;
use App\Models\User;
use App\Services\CacheService;
use App\Services\MediaService;
use App\Services\LoginThrottler;

final class AdminController
{
    private function types(): array
    {
        return [
            'projects' => ['table' => 'projects', 'title' => 'Projects', 'required' => 'title', 'json' => ['tech_stack', 'metrics', 'gallery'], 'ints' => ['year', 'is_featured', 'is_published'], 'dates' => ['published_at'], 'images' => ['cover_image', 'og_image']],
            'posts' => ['table' => 'posts', 'title' => 'Blog Posts', 'required' => 'title', 'json' => ['tags'], 'ints' => ['is_published'], 'dates' => ['published_at'], 'images' => ['cover_image', 'og_image']],
            'services' => ['table' => 'services', 'title' => 'Services', 'required' => 'title', 'json' => ['deliverables'], 'ints' => ['is_published', 'sort_order'], 'dates' => [], 'images' => ['og_image']],
            'testimonials' => ['table' => 'testimonials', 'title' => 'Testimonials', 'required' => 'client_name', 'json' => [], 'ints' => ['rating', 'is_published'], 'dates' => [], 'images' => ['avatar']],
            'faqs' => ['table' => 'faqs', 'title' => 'FAQs', 'required' => 'question', 'json' => [], 'ints' => ['is_published', 'sort_order'], 'dates' => [], 'images' => []],
        ];
    }

    private function audit(string $action, string $entity, ?int $id = null, array $details = []): void
    {
        DB::insert('activity_log', [
            'user_id' => $_SESSION['admin_id'] ?? null, 'action' => $action, 'entity_type' => $entity,
            'entity_id' => $id, 'details' => json_encode($details, JSON_UNESCAPED_SLASHES), 'ip_hash' => ip_hash(),
        ]);
    }

    public function login(Request $request): string
    {
        if (!empty($_SESSION['admin_id'])) {
            redirect('/admin');
        }
        if ($request->isPost()) {
            $email = strtolower($request->string('email'));
            $password = $request->string('password');
            $user = User::findByEmail($email);
            if ($user && LoginThrottler::isLocked($user['locked_until'])) {
                flash('error', 'Too many failed attempts. Please wait 60 seconds and try again.');
                return View::render('admin/login', ['seo' => ['title' => 'Admin Sign In', 'description' => 'Secure administration sign in.', 'canonical' => url('/admin/login'), 'og_image' => '/assets/img/og/default.png', 'noindex' => true]], null);
            }
            if ($user && password_verify($password, (string)$user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$user['id'];
                $_SESSION['admin_name'] = $user['name'];
                User::recordSuccess((int)$user['id']);
                $this->audit('login', 'user', (int)$user['id']);
                redirect('/admin');
            }
            if ($user) {
                $attempts = LoginThrottler::nextAttempts((int)$user['failed_attempts']);
                User::recordFailure((int)$user['id'], $attempts, LoginThrottler::shouldLock($attempts) ? LoginThrottler::lockedUntil() : null);
            }
            $this->audit('failed_login', 'user', $user['id'] ?? null, ['email' => $email]);
            flash('error', 'Invalid email or password.');
        }
        return View::render('admin/login', ['seo' => ['title' => 'Admin Sign In', 'description' => 'Secure administration sign in.', 'canonical' => url('/admin/login'), 'og_image' => '/assets/img/og/default.png', 'noindex' => true]], null);
    }

    public function logout(Request $request): never
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->audit('logout', 'user', (int)$_SESSION['admin_id']);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/admin/login');
    }

    public function dashboard(Request $request): string
    {
        $counts = [
            'projects' => (int)DB::scalar('SELECT COUNT(*) FROM projects'),
            'posts' => (int)DB::scalar('SELECT COUNT(*) FROM posts'),
            'leads' => (int)DB::scalar("SELECT COUNT(*) FROM leads WHERE status='new'"),
            'subscribers' => (int)DB::scalar('SELECT COUNT(*) FROM newsletter_subscribers'),
        ];
        return View::render('admin/dashboard', [
            'title' => 'Dashboard', 'counts' => $counts, 'leads' => Lead::recent(6),
            'activity' => DB::all('SELECT a.*, u.name FROM activity_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 12'),
        ], 'layouts/admin');
    }

    public function collection(Request $request, string $type): string
    {
        $config = $this->types()[$type] ?? null;
        if (!$config) return (new ErrorController())->notFound();
        $items = DB::all('SELECT * FROM ' . $config['table'] . ' ORDER BY id DESC LIMIT 200');
        return View::render('admin/collection', ['title' => $config['title'], 'type' => $type, 'items' => $items], 'layouts/admin');
    }

    public function edit(Request $request, string $type, ?string $id = null): string
    {
        $config = $this->types()[$type] ?? null;
        if (!$config) return (new ErrorController())->notFound();
        $item = $id ? DB::select('SELECT * FROM ' . $config['table'] . ' WHERE id=?', [(int)$id]) : [];
        if ($id && !$item) {
            flash('error', 'Record not found.');
            redirect('/admin/' . $type);
        }
        return View::render('admin/edit', ['title' => ($id ? 'Edit ' : 'New ') . $config['title'], 'type' => $type, 'item' => $item ?? []], 'layouts/admin');
    }

    public function save(Request $request, string $type, ?string $id = null): never
    {
        $config = $this->types()[$type] ?? null;
        if (!$config) redirect('/admin');
        $id = $id ? (int)$id : null;
        $titleField = $config['required'];
        $label = ucwords(str_replace('_', ' ', $titleField));
        $validator = (new Validator())->required($titleField, $request->input($titleField), $label)->max($titleField, $request->string($titleField), 220, $label);
        if ($type === 'posts') {
            $validator->required('excerpt', $request->input('excerpt'), 'Excerpt')->required('body', $request->input('body'), 'Body');
        }
        if (!$validator->passes()) {
            $_SESSION['_old'] = $_POST;
            flash('error', $validator->first() ?? 'Please check the form.');
            redirect('/admin/' . $type . ($id ? '/' . $id . '/edit' : '/new'));
        }

        $allowed = match ($type) {
            'projects' => ['title','slug','client','year','category','service_slug','summary','body','tech_stack','metrics','live_url','repo_url','cover_image','is_featured','is_published','published_at','meta_title','meta_description','og_image'],
            'posts' => ['title','slug','excerpt','body','author','tags','cover_image','is_published','published_at','meta_title','meta_description','og_image'],
            'services' => ['title','slug','summary','body','icon','deliverables','is_published','sort_order','meta_title','meta_description','og_image'],
            'testimonials' => ['client_name','company','role','quote','rating','avatar','is_published'],
            'faqs' => ['question','answer','category','sort_order','is_published'],
        };
        $fields = array_intersect(array_keys($_POST), $allowed);
        $fields = array_values(array_diff($fields, ['_token']));
        $data = [];
        foreach ($fields as $field) {
            if (!preg_match('/^[a-z_]+$/', $field)) continue;
            $value = $request->input($field);
            if (in_array($field, $config['json'], true)) {
                $decoded = json_decode((string)$value, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $parts = preg_split('/[\n,]+/', (string)$value) ?: [];
                    $parts = array_values(array_filter(array_map('trim', $parts)));
                    $decoded = $field === 'metrics' ? [] : $parts;
                    if ($field === 'metrics') {
                        foreach ($parts as $part) {
                            [$key, $val] = array_pad(explode(':', $part, 2), 2, '');
                            if (trim($key) !== '') $decoded[trim($key)] = trim($val);
                        }
                    }
                }
                $data[$field] = json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            } elseif (in_array($field, $config['ints'], true)) {
                $data[$field] = (int)(bool)$value;
                if (in_array($field, ['year', 'sort_order', 'rating'], true)) $data[$field] = (int)$value;
            } elseif (in_array($field, $config['dates'], true)) {
                $data[$field] = $value !== '' ? date('Y-m-d H:i:s', strtotime((string)$value)) : null;
            } else {
                $data[$field] = trim((string)$value);
            }
        }
        if (empty($data['slug']) && isset($data['title'])) $data['slug'] = slugify((string)$data['title']);
        if (isset($data['slug'])) $data['slug'] = slugify((string)$data['slug']);
        foreach (['is_published', 'is_featured'] as $booleanField) {
            if (in_array($booleanField, $config['ints'], true)) {
                $data[$booleanField] = isset($_POST[$booleanField]) ? 1 : 0;
            }
        }
        if ($type === 'projects' && empty($data['year'])) $data['year'] = (int)date('Y');
        if (($type === 'projects' || $type === 'posts') && !empty($data['is_published']) && empty($data['published_at'])) $data['published_at'] = gmdate('Y-m-d H:i:s');

        $media = new MediaService();
        foreach ($config['images'] as $imageField) {
            $file = $request->file($imageField);
            if ($file) {
                $path = $media->upload($file, 'image');
                if (!$path) {
                    flash('error', 'Image upload failed. Use JPG, PNG, WebP or AVIF under 5 MB.');
                    redirect('/admin/' . $type . ($id ? '/' . $id . '/edit' : '/new'));
                }
                $data[$imageField] = $path;
            } elseif (array_key_exists($imageField, $data) && $data[$imageField] === '') {
                unset($data[$imageField]);
            }
        }

        $data['updated_by'] = (int)$_SESSION['admin_id'];
        if (!$id) $data['created_by'] = (int)$_SESSION['admin_id'];
        try {
            if ($id) DB::update($config['table'], $id, $data);
            else $id = DB::insert($config['table'], $data);
        } catch (\Throwable $exception) {
            (new \App\Core\Logger())->error('Admin save failed', ['type' => $type, 'message' => $exception->getMessage()]);
            flash('error', 'Could not save this record. Check that the slug is unique.');
            redirect('/admin/' . $type . ($id ? '/' . $id . '/edit' : '/new'));
        }
        $this->audit($id ? 'update' : 'create', $type, $id, ['changed_fields' => array_keys($data)]);
        CacheService::purgeAll();
        flash('success', 'Record saved and public cache purged.');
        redirect('/admin/' . $type);
    }

    public function delete(Request $request, string $type, string $id): never
    {
        $config = $this->types()[$type] ?? null;
        if (!$config) redirect('/admin');
        try {
            DB::execute('DELETE FROM ' . $config['table'] . ' WHERE id=?', [(int)$id]);
            $this->audit('delete', $type, (int)$id);
            CacheService::purgeAll();
            flash('success', 'Record deleted.');
        } catch (\Throwable $exception) {
            flash('error', 'This record is still referenced and cannot be deleted.');
        }
        redirect('/admin/' . $type);
    }

    public function preview(Request $request, string $type, string $id): string
    {
        $config = $this->types()[$type] ?? null;
        if (!$config) return (new ErrorController())->notFound();
        $item = DB::select('SELECT * FROM ' . $config['table'] . ' WHERE id=?', [(int)$id]);
        if (!$item) return (new ErrorController())->notFound();
        return View::render('admin/preview', ['title' => 'Preview', 'type' => $type, 'item' => $item], 'layouts/admin');
    }

    public function leads(Request $request): string
    {
        return View::render('admin/leads', ['title' => 'Leads Inbox', 'leads' => Lead::recent(200)], 'layouts/admin');
    }

    public function updateLead(Request $request, string $id): never
    {
        $status = $request->string('status', 'new');
        if (!in_array($status, ['new', 'contacted', 'qualified', 'archived'], true)) redirect('/admin/leads');
        DB::execute('UPDATE leads SET status=?, updated_by=? WHERE id=?', [$status, (int)$_SESSION['admin_id'], (int)$id]);
        $this->audit('update', 'lead', (int)$id, ['status' => $status]);
        flash('success', 'Lead status updated.');
        redirect('/admin/leads');
    }

    public function media(Request $request): string
    {
        return View::render('admin/media', ['title' => 'Media Library', 'media' => MediaAsset::all()], 'layouts/admin');
    }

    public function saveMedia(Request $request): never
    {
        $id = $request->input('id') ? (int)$request->input('id') : null;
        $validator = (new Validator())
            ->required('provider', $request->input('provider'), 'Provider')
            ->required('creator', $request->input('creator'), 'Creator')
            ->required('source_url', $request->input('source_url'), 'Source URL')
            ->required('license', $request->input('license'), 'License')
            ->required('license_url', $request->input('license_url'), 'License URL');
        if (!$validator->passes()) {
            flash('error', $validator->first() ?? 'Complete all provenance fields.');
            redirect('/admin/media');
        }
        $data = [
            'provider' => $request->string('provider'), 'creator' => $request->string('creator'),
            'source_url' => $request->string('source_url'), 'license' => $request->string('license'),
            'license_url' => $request->string('license_url'), 'poster_filename' => $request->string('poster_filename') ?: null,
            'slot' => $request->string('slot', 'hero-cloud'), 'active' => (int)(bool)$request->input('active'),
            'updated_by' => (int)$_SESSION['admin_id'],
        ];
        $media = new MediaService();
        if ($file = $request->file('video')) {
            $path = $media->upload($file, 'video');
            if (!$path) { flash('error', 'Video upload failed. Use MP4 or WebM under 10 MB.'); redirect('/admin/media'); }
            $data['filename'] = $path;
        }
        if ($file = $request->file('poster')) {
            $path = $media->upload($file, 'image');
            if (!$path) { flash('error', 'Poster upload failed.'); redirect('/admin/media'); }
            $data['poster_filename'] = $path;
        }
        DB::transaction(function () use ($id, $data): void {
            $mediaId = $id;
             if ($id) DB::update('media_assets', $id, $data);
             else {
                if (empty($data['filename'])) $data['filename'] = 'hero-cloud.webm';
                $data['created_by'] = (int)$_SESSION['admin_id'];
                $mediaId = DB::insert('media_assets', $data);
             }
            if (!empty($data['active'])) DB::execute('UPDATE media_assets SET active=0 WHERE slot=? AND id<>?', [$data['slot'], $mediaId]);
         });
        $this->audit($id ? 'update' : 'create', 'media_asset', $id);
        CacheService::purgeAll();
        flash('success', 'Media provenance saved.');
        redirect('/admin/media');
    }

    public function seo(Request $request): string
    {
        $missing = [];
        foreach (['projects' => 'title', 'posts' => 'title', 'services' => 'title'] as $table => $field) {
            foreach (DB::all("SELECT id, {$field} AS title FROM {$table} WHERE (meta_title IS NULL OR meta_title='' OR meta_description IS NULL OR meta_description='') LIMIT 100") as $row) {
                $missing[] = ['type' => $table, 'id' => $row['id'], 'title' => $row['title']];
            }
        }
        $validPaths = ['/', '/about', '/services', '/projects', '/case-studies', '/blog', '/contact', '/faq', '/privacy', '/terms', '/cv', '/rss'];
        foreach (['services' => '/services/', 'projects' => '/projects/', 'posts' => '/blog/'] as $table => $prefix) {
            foreach (DB::all('SELECT slug FROM ' . $table . ' WHERE is_published=1') as $row) {
                $validPaths[] = $prefix . $row['slug'];
            }
        }
        $brokenLinks = [];
        foreach (['projects' => 'title', 'posts' => 'title', 'services' => 'title'] as $table => $titleField) {
            foreach (DB::all('SELECT id, ' . $titleField . ' AS title, body FROM ' . $table . ' WHERE is_published=1') as $row) {
                preg_match_all('/\]\((\/[^)\s#?]+)/', (string)$row['body'], $matches);
                foreach (array_unique($matches[1] ?? []) as $path) {
                    if (!in_array($path, $validPaths, true)) {
                        $brokenLinks[] = ['type' => $table, 'id' => $row['id'], 'title' => $row['title'], 'path' => $path];
                    }
                }
            }
        }
        return View::render('admin/seo', [
            'title' => 'SEO Dashboard', 'meta' => DB::all('SELECT * FROM page_meta ORDER BY page_key'), 'missing' => $missing,
            'brokenLinks' => $brokenLinks,
            'robots' => Setting::get('robots_txt', file_get_contents(dirname(__DIR__, 2) . '/public/robots.txt') ?: ''),
        ], 'layouts/admin');
    }

    public function saveSeo(Request $request): never
    {
        if ($request->string('form_action') === 'regenerate') {
            CacheService::purgeAll();
            flash('success', 'Sitemap cache purged. The sitemap is generated dynamically from the database.');
            redirect('/admin/seo');
        }
        if ($request->input('robots_txt') !== null) Setting::set('robots_txt', $request->string('robots_txt'));
        $key = $request->string('page_key');
        if ($key !== '') {
            $data = [
                'page_key' => $key, 'title' => $request->string('title') ?: null,
                'description' => $request->string('description') ?: null, 'og_image' => $request->string('og_image') ?: null,
                'canonical_override' => $request->string('canonical_override') ?: null,
                'noindex' => (int)(bool)$request->input('noindex'), 'updated_by' => (int)$_SESSION['admin_id'],
            ];
            $existing = DB::select('SELECT id FROM page_meta WHERE page_key=?', [$key]);
            if ($existing) DB::update('page_meta', (int)$existing['id'], $data);
            else { $data['created_by'] = (int)$_SESSION['admin_id']; DB::insert('page_meta', $data); }
        }
        $this->audit('update', 'seo');
        CacheService::purgeAll();
        flash('success', 'SEO settings saved.');
        redirect('/admin/seo');
    }

    public function redirects(Request $request): string
    {
        return View::render('admin/redirects', ['title' => 'Redirect Manager', 'redirects' => DB::all('SELECT * FROM redirects ORDER BY id DESC')], 'layouts/admin');
    }

    public function saveRedirect(Request $request): never
    {
        $from = '/' . ltrim($request->string('from_path'), '/');
        $to = $request->string('to_path');
        $status = (int)$request->input('status_code', 301);
        $validator = (new Validator())->required('from_path', $from, 'From path')->required('to_path', $to, 'To path');
        if (!str_starts_with($from, '/') || !str_starts_with($to, '/') || !in_array($status, [301, 302], true)) {
            flash('error', 'Use root-relative paths and a 301 or 302 status.');
            redirect('/admin/redirects');
        }
        if (!$validator->passes()) { flash('error', $validator->first() ?? 'Complete both paths.'); redirect('/admin/redirects'); }
        DB::insert('redirects', ['from_path' => $from, 'to_path' => $to, 'status_code' => $status, 'created_by' => (int)$_SESSION['admin_id'], 'updated_by' => (int)$_SESSION['admin_id']]);
        $this->audit('create', 'redirect', null, ['from' => $from, 'to' => $to]);
        flash('success', 'Redirect created.');
        redirect('/admin/redirects');
    }

    public function settings(Request $request): string
    {
        return View::render('admin/settings', ['title' => 'Settings', 'settings' => Setting::all(), 'profile' => DB::select('SELECT * FROM profiles WHERE id=1')], 'layouts/admin');
    }

    public function homepage(Request $request): string
    {
        return View::render('admin/homepage', [
            'title' => 'Homepage Editor',
            'content' => Homepage::get(),
        ], 'layouts/admin');
    }

    public function saveHomepage(Request $request): never
    {
        $current = Homepage::get();
        $defaults = Homepage::defaults();
        $input = (array)$request->input('content', []);
        $clean = $current;

        foreach (['name', 'role', 'nav_cta_label', 'nav_cta_url', 'footer_description', 'email', 'newsletter_heading', 'newsletter_button_label', 'newsletter_placeholder', 'footer_explore_heading', 'footer_connect_heading', 'footer_social_heading', 'footer_case_studies_label', 'footer_faq_label', 'footer_cv_label', 'footer_rss_label'] as $field) {
            if (array_key_exists($field, (array)($input['brand'] ?? []))) {
                $clean['brand'][$field] = trim((string)$input['brand'][$field]);
            }
        }
        foreach (['linkedin', 'github', 'x', 'youtube', 'credly'] as $field) {
            if (array_key_exists($field, (array)($input['social'] ?? []))) {
                $clean['social'][$field] = trim((string)$input['social'][$field]);
            }
        }
        foreach (['services', 'projects', 'about', 'blog', 'contact'] as $field) {
            if (array_key_exists($field, (array)($input['navigation'] ?? []))) {
                $clean['navigation'][$field] = trim((string)$input['navigation'][$field]);
            }
        }

        $heroFields = ['availability', 'eyebrow', 'heading_before', 'heading_highlight', 'heading_after', 'subheading', 'primary_cta_label', 'primary_cta_url', 'secondary_cta_label', 'secondary_cta_url'];
        foreach ($heroFields as $field) {
            if (array_key_exists($field, (array)($input['hero'] ?? []))) {
                $clean['hero'][$field] = trim((string)$input['hero'][$field]);
            }
        }
        if (isset($input['hero']['metrics']) && is_array($input['hero']['metrics'])) {
            $clean['hero']['metrics'] = [];
            foreach ($input['hero']['metrics'] as $metric) {
                if (!is_array($metric)) continue;
                $value = trim((string)($metric['value'] ?? ''));
                $label = trim((string)($metric['label'] ?? ''));
                if ($value === '' && $label === '') continue;
                $clean['hero']['metrics'][] = [
                    'value' => $value,
                    'suffix' => trim((string)($metric['suffix'] ?? '')),
                    'label' => $label,
                ];
            }
        }

        foreach (isset($input['sections']) && is_array($input['sections']) ? $defaults['sections'] : [] as $key => $sectionDefaults) {
            $sectionInput = (array)($input['sections'][$key] ?? []);
            $clean['sections'][$key]['enabled'] = isset($sectionInput['enabled']);
            if (array_key_exists('order', $sectionInput)) $clean['sections'][$key]['order'] = (int)$sectionInput['order'];
            if (array_key_exists('limit', $sectionDefaults) && array_key_exists('limit', $sectionInput)) {
                $clean['sections'][$key]['limit'] = max(1, min(12, (int)$sectionInput['limit']));
            }
            foreach ($sectionDefaults as $field => $defaultValue) {
                if (in_array($field, ['enabled', 'order', 'limit', 'items'], true)) continue;
                if (array_key_exists($field, $sectionInput)) {
                    $clean['sections'][$key][$field] = trim((string)$sectionInput[$field]);
                }
            }
            if ($key === 'trust' && array_key_exists('items', $sectionInput)) {
                $items = preg_split('/\R/', (string)$sectionInput['items']) ?: [];
                $clean['sections'][$key]['items'] = array_values(array_filter(array_map('trim', $items), static fn(string $item): bool => $item !== ''));
            }
            if ($key === 'metrics' && isset($sectionInput['items']) && is_array($sectionInput['items'])) {
                $clean['sections'][$key]['items'] = [];
                foreach ($sectionInput['items'] as $metric) {
                    if (!is_array($metric)) continue;
                    $value = trim((string)($metric['value'] ?? ''));
                    $label = trim((string)($metric['label'] ?? ''));
                    if ($value === '' && $label === '') continue;
                    $clean['sections'][$key]['items'][] = [
                        'value' => $value,
                        'suffix' => trim((string)($metric['suffix'] ?? '')),
                        'label' => $label,
                    ];
                }
            }
        }

        if ($file = $request->file('logo')) {
            $path = (new MediaService())->upload($file, 'image');
            if (!$path) {
                flash('error', 'Logo upload failed. Use JPG, PNG, WebP or AVIF under 5 MB.');
                redirect('/admin/homepage');
            }
            $clean['brand']['logo'] = $path;
        }

        Homepage::save($clean);
        Homepage::syncProfileSocials($clean['social']);
        Setting::set('site_name', $clean['brand']['name']);
        $this->audit('update', 'homepage', null, ['sections' => array_keys($clean['sections'])]);
        CacheService::purgeAll();
        flash('success', 'Homepage updated. Public cache purged.');
        redirect('/admin/homepage');
    }

    public function saveSettings(Request $request): never
    {
        foreach ((array)$request->input('settings', []) as $key => $value) {
            if (!preg_match('/^[a-z0-9_]+$/', (string)$key)) continue;
            Setting::set((string)$key, trim((string)$value));
        }
        DB::update('profiles', 1, [
            'name' => $request->string('profile_name'), 'title' => $request->string('profile_title'),
            'bio' => $request->string('profile_bio'), 'email' => $request->string('profile_email'),
            'phone' => $request->string('profile_phone'), 'location' => $request->string('profile_location'),
            'availability_status' => $request->string('profile_availability'), 'updated_by' => (int)$_SESSION['admin_id'],
        ]);
        if ($file = $request->file('cv')) {
            $path = (new MediaService())->upload($file, 'document');
            if ($path) DB::update('profiles', 1, ['cv_file' => $path, 'updated_by' => (int)$_SESSION['admin_id']]);
            else flash('error', 'CV upload failed. Use a PDF under 5 MB.');
        }
        $newPassword = $request->string('new_password');
        if ($newPassword !== '') {
            $user = User::find((int)$_SESSION['admin_id']);
            $passwordValidator = (new Validator())->min('new_password', $newPassword, 12, 'New password');
            if (!$user || !password_verify($request->string('current_password'), (string)$user['password_hash'])) {
                flash('error', 'Your current password is incorrect.');
                redirect('/admin/settings');
            }
            if ($newPassword !== $request->string('confirm_password')) {
                flash('error', 'New password and confirmation do not match.');
                redirect('/admin/settings');
            }
            if (!$passwordValidator->passes()) {
                flash('error', $passwordValidator->first() ?? 'Choose a stronger password.');
                redirect('/admin/settings');
            }
            DB::update('users', (int)$user['id'], ['password_hash' => password_hash($newPassword, PASSWORD_BCRYPT)]);
            $this->audit('password_change', 'user', (int)$user['id']);
        }
        $this->audit('update', 'settings');
        CacheService::purgeAll();
        flash('success', 'Settings saved.');
        redirect('/admin/settings');
    }

    public function backup(Request $request): Response
    {
        $tables = ['users','profiles','services','projects','case_studies','posts','testimonials','faqs','leads','newsletter_subscribers','settings','media_assets','activity_log','redirects','page_meta'];
        $pdo = DB::connection();
        $encoding = (string)config('db.driver') === 'pgsql' ? "SET client_encoding = 'UTF8';\n" : "SET NAMES utf8mb4;\n";
        $sql = "-- Samson Musyoka portfolio backup\n-- Generated " . gmdate('c') . "\n" . $encoding;
        foreach ($tables as $table) {
            $rows = DB::all('SELECT * FROM ' . $table);
            foreach ($rows as $row) {
                $values = array_map(static function ($value) use ($pdo) { return $value === null ? 'NULL' : $pdo->quote((string)$value); }, $row);
                $columns = implode(',', array_map([DB::class, 'quoteIdentifier'], array_keys($row)));
                $sql .= 'INSERT INTO ' . $table . ' (' . $columns . ') VALUES (' . implode(',', $values) . ");\n";
            }
        }
        $directory = dirname(__DIR__, 2) . '/storage/backups';
        if (!is_dir($directory)) mkdir($directory, 0775, true);
        $filename = 'backup-' . gmdate('Ymd-His') . '.sql';
        file_put_contents($directory . '/' . $filename, $sql);
        $this->audit('backup', 'database');
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');
        readfile($directory . '/' . $filename);
        return (new Response())->setContent('');
    }

    public function activity(Request $request): string
    {
        return View::render('admin/activity', ['title' => 'Activity Log', 'activity' => DB::all('SELECT a.*, u.name FROM activity_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 250')], 'layouts/admin');
    }
}
